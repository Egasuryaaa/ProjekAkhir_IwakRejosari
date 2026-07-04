<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DokuService
{
    private string $clientId;
    private string $secretKey;
    private string $baseUrl;

    /**
     * DOKU Direct API v2 endpoint paths per channel.
     * Each bank/retail has its own unique path.
     */
    private const CHANNEL_PATHS = [
        // Virtual Account channels
        'BRI'       => '/bri-virtual-account/v2/payment-code',
        'BNI'       => '/bni-virtual-account/v2/payment-code',
        'CIMB'      => '/cimb-virtual-account/v2/payment-code',
        'BSI'       => '/bsm-virtual-account/v2/payment-code', // BSI is mapped to BSM
        'BJB'       => '/doku-virtual-account/v2/payment-code',
        'BTN'       => '/doku-virtual-account/v2/payment-code',
        // Retail / Online-to-Offline channels
        'ALFAMART'  => '/alfa-online-to-offline/v2/payment-code',
        'INDOMARET' => '/indomaret-online-to-offline/v2/payment-code',
    ];

    /**
     * Fallback to DOKU Checkout if channel is not in the Direct API map.
     */
    private const CHECKOUT_PATH = '/checkout/v1/payment';

    public function __construct()
    {
        $this->clientId  = config('doku.client_id');
        $this->secretKey = config('doku.secret_key');
        $this->baseUrl   = rtrim(config('doku.base_url', 'https://api.doku.com'), '/');

        Log::info('DokuService initialized', [
            'client_id_prefix' => substr($this->clientId, 0, 10) . '...',
            'base_url'         => $this->baseUrl,
        ]);
    }

    // ------------------------------------------------------------------
    //  Signature helpers
    // ------------------------------------------------------------------

    /**
     * Generate DOKU HMAC-SHA256 signature for POST requests.
     */
    private function generateSignature(string $requestId, string $timestamp, string $targetPath, string $jsonBody): string
    {
        $digest = base64_encode(hash('sha256', $jsonBody, true));

        $signatureComponent = implode("\n", [
            "Client-Id:{$this->clientId}",
            "Request-Id:{$requestId}",
            "Request-Timestamp:{$timestamp}",
            "Request-Target:{$targetPath}",
            "Digest:{$digest}",
        ]);

        $signature = base64_encode(hash_hmac('sha256', $signatureComponent, $this->secretKey, true));
        return "HMACSHA256={$signature}";
    }

    /**
     * Generate signature for GET requests (no body / no Digest).
     */
    private function generateSignatureGet(string $requestId, string $timestamp, string $targetPath): string
    {
        $signatureComponent = implode("\n", [
            "Client-Id:{$this->clientId}",
            "Request-Id:{$requestId}",
            "Request-Timestamp:{$timestamp}",
            "Request-Target:{$targetPath}",
        ]);

        $signature = base64_encode(hash_hmac('sha256', $signatureComponent, $this->secretKey, true));
        return "HMACSHA256={$signature}";
    }

    /**
     * Build standard DOKU request headers.
     */
    private function buildHeaders(string $requestId, string $timestamp, string $signature): array
    {
        return [
            'Client-Id'         => $this->clientId,
            'Request-Id'        => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature'         => $signature,
            'Content-Type'      => 'application/json',
        ];
    }

    // ------------------------------------------------------------------
    //  Public API methods
    // ------------------------------------------------------------------

    /**
     * Create a payment using DOKU Direct API.
     *
     * For supported channels (BRI, BNI, CIMB, BSI, BJB, BTN, ALFAMART, INDOMARET)
     * this calls the channel-specific endpoint and returns the VA number / payment code
     * directly. For unsupported channels it falls back to DOKU Checkout.
     *
     * @param array $data  Expected keys: external_id, amount, description,
     *                     customer_name, customer_email, customer_phone,
     *                     payment_method, payment_channel,
     *                     success_redirect_url, failure_redirect_url.
     */
    public function createPayment(array $data): array
    {
        $channel = strtoupper($data['payment_channel'] ?? '');
        $paymentMethod = strtolower($data['payment_method'] ?? 'bank_transfer');

        if (isset(self::CHANNEL_PATHS[$channel])) {
            return $this->createDirectPayment($data, $channel);
        }

        // If not mapped, return error instead of webview fallback
        return [
            'success' => false,
            'error' => "Metode pembayaran $channel tidak didukung melalui Direct API."
        ];
    }

    private function createSnapQrisPayment(array $data): array
    {
        try {
            $accessToken = $this->getB2bAccessToken();
            if (!$accessToken) {
                return ['success' => false, 'error' => 'Failed to obtain B2B Access Token'];
            }

            $endpoint = '/snap-adapter/b2b/v1.0/qr/qr-mpm-generate';
            $url = $this->baseUrl . $endpoint;
            $timestamp = date('c'); // ISO8601 format
            $externalId = $data['external_id'];

            $body = [
                'partnerReferenceNo' => $externalId,
                'amount' => [
                    'value' => number_format($data['amount'], 2, '.', ''),
                    'currency' => 'IDR'
                ],
                'merchantId' => config('doku.merchant_id', ''),
                'terminalId' => config('doku.terminal_id', 'A01'),
                'validityPeriod' => gmdate('c', strtotime('+'.config('doku.payment_due_date', 1440).' minutes'))
            ];

            $jsonBody = json_encode($body);
            $hashBody = strtolower(hash('sha256', $jsonBody));
            $stringToSign = "POST:" . $endpoint . ":" . $accessToken . ":" . $hashBody . ":" . $timestamp;
            $signature = base64_encode(hash_hmac('sha512', $stringToSign, $this->secretKey, true));

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'X-TIMESTAMP'   => $timestamp,
                'X-SIGNATURE'   => $signature,
                'X-PARTNER-ID'  => $this->clientId,
                'X-EXTERNAL-ID' => $externalId,
                'CHANNEL-ID'    => 'QRIS',
                'Content-Type'  => 'application/json',
            ])->post($url, $body);

            $responseData = $response->json();
            Log::info('DOKU SNAP QRIS Response', ['status' => $response->status(), 'body' => $responseData]);

            if ($response->successful() && isset($responseData['qrContent'])) {
                $expiresAt = now()->addMinutes(config('doku.payment_due_date', 1440))->format('Y-m-d\TH:i:sP');
                return [
                    'success' => true,
                    'data' => [
                        'payment_id'       => $externalId,
                        'invoice_id'       => $externalId,
                        'external_id'      => $externalId,
                        'status'           => 'pending',
                        'amount'           => (int) round($data['amount']),
                        'qr_code'          => $responseData['qrContent'],
                        'payment_url'      => null,
                        'invoice_url'      => null,
                        'expired_at'       => $expiresAt,
                        'currency'         => 'IDR',
                        'description'      => $data['description'] ?? '',
                    ]
                ];
            }

            return [
                'success' => false,
                'error' => $responseData['responseMessage'] ?? ($responseData['error']['message'] ?? 'Unknown error')
            ];

        } catch (\Exception $e) {
            Log::error('DOKU SNAP QRIS exception: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Internal error while creating SNAP QRIS'];
        }
    }

    private function getB2bAccessToken(): ?string
    {
        $endpoint = '/authorization/v1/access-token/b2b';
        $url = $this->baseUrl . $endpoint;
        $timestamp = date('c');

        $stringToSign = $this->clientId . '|' . $timestamp;
        
        $privateKeyPath = storage_path('doku_private.pem');
        if (!file_exists($privateKeyPath)) {
            Log::error('DOKU Private Key not found at ' . $privateKeyPath);
            return null;
        }

        $privateKey = file_get_contents($privateKeyPath);
        openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        $signatureBase64 = base64_encode($signature);

        $body = ['grantType' => 'client_credentials'];

        $response = Http::withHeaders([
            'X-CLIENT-KEY' => $this->clientId,
            'X-TIMESTAMP'  => $timestamp,
            'X-SIGNATURE'  => $signatureBase64,
            'Content-Type' => 'application/json',
        ])->post($url, $body);

        $responseData = $response->json();

        if ($response->successful() && isset($responseData['accessToken'])) {
            return $responseData['accessToken'];
        }

        Log::error('DOKU SNAP B2B Token failed', ['status' => $response->status(), 'body' => $responseData]);
        return null;
    }

    /**
     * Create a payment via DOKU Direct API v2 (returns VA number / payment code).
     */
    private function createDirectPayment(array $data, string $channel): array
    {
        try {
            $targetPath = self::CHANNEL_PATHS[$channel];
            $requestId  = bin2hex(random_bytes(16));
            $timestamp  = gmdate('Y-m-d\TH:i:s\Z');
            $paymentMethod = strtolower($data['payment_method'] ?? 'bank_transfer');

            $virtualAccountInfo = [
                'expired_time'           => config('doku.payment_due_date', 1440), // minutes
                'reusable_status'        => false,
                'info1'                  => substr($data['description'] ?? 'Pembayaran', 0, 20),
            ];

            if ($channel === 'BNI') {
                // Must be < 13 characters
                $virtualAccountInfo['merchant_unique_reference'] = substr(str_replace(['-', '_'], '', $data['external_id']), -12);
            }

            // IMPORTANT: notification_url MUST be included in the request body
            // for DOKU Direct API v2. Dashboard-only config is NOT sufficient.
            $notificationUrl = config('doku.notification_url');

            $body = [
                'order' => [
                    'invoice_number' => $data['external_id'],
                    'amount'         => (int) round($data['amount']),
                ],
                'virtual_account_info' => $virtualAccountInfo,
                'customer' => [
                    'name'  => $data['customer_name'] ?? 'Customer',
                    'email' => $data['customer_email'] ?? 'customer@example.com',
                ],
            ];

            // Add notification_url for payment callback
            if ($notificationUrl) {
                $body['additional_info'] = [
                    'callback_url' => $notificationUrl,
                ];
            }

            // For retail channels (Alfamart / Indomaret) the body structure differs slightly
            if (in_array($channel, ['ALFAMART', 'INDOMARET'])) {
                $body = [
                    'order' => [
                        'invoice_number' => $data['external_id'],
                        'amount'         => (int) round($data['amount']),
                    ],
                    'online_to_offline_info' => [
                        'expired_time' => config('doku.payment_due_date', 1440),
                        'reusable_status' => false,
                        'info1' => $data['description'] ?? 'Pembayaran',
                    ],
                    'customer' => [
                        'name'  => $data['customer_name'] ?? 'Customer',
                        'email' => $data['customer_email'] ?? 'customer@example.com',
                    ],
                ];
                // Add notification_url for retail payment callback
                if ($notificationUrl) {
                    $body['additional_info'] = [
                        'callback_url' => $notificationUrl,
                    ];
                }
            }

            $jsonBody  = json_encode($body);
            $signature = $this->generateSignature($requestId, $timestamp, $targetPath, $jsonBody);
            $headers   = $this->buildHeaders($requestId, $timestamp, $signature);

            Log::info('Creating DOKU Direct payment', [
                'channel'     => $channel,
                'target_path' => $targetPath,
                'request_id'  => $requestId,
                'external_id' => $data['external_id'],
                'amount'      => $data['amount'],
            ]);

            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->withBody($jsonBody, 'application/json')
                ->post($this->baseUrl . $targetPath);

            Log::info('DOKU Direct API Response', [
                'channel' => $channel,
                'status'  => $response->status(),
                'body'    => $response->body(),
            ]);

            if ($response->successful()) {
                $responseData = $response->json();

                // Parse VA number or payment code from response
                $parsedResult = $this->parseDirectResponse($responseData, $channel, $paymentMethod);

                Log::info('DOKU Direct payment created successfully', [
                    'channel'        => $channel,
                    'virtual_account' => $parsedResult['virtual_account'] ?? null,
                    'payment_code'   => $parsedResult['payment_code'] ?? null,
                ]);

                $expiresAt = null;
                if (!empty($parsedResult['expired_date'])) {
                    $expiresAt = $this->parseDokuDate($parsedResult['expired_date']);
                } else {
                    $expiresAt = now()->addMinutes(config('doku.payment_due_date', 1440))->toIso8601String();
                }

                return [
                    'success' => true,
                    'data'    => [
                        'payment_id'       => $requestId,
                        'invoice_id'       => $requestId,
                        'external_id'      => $data['external_id'],
                        'status'           => 'pending',
                        'amount'           => (int) round($data['amount']),
                        'virtual_account'  => $parsedResult['virtual_account'] ?? null,
                        'payment_code'     => $parsedResult['payment_code'] ?? null,
                        'qr_code'          => $parsedResult['qr_code'] ?? null,
                        'payment_url'      => null, // No redirect URL – we show VA/code in-app
                        'invoice_url'      => null,
                        'expired_at'       => $expiresAt,
                        'how_to_pay'       => $this->getHowToPay($channel),
                        'channel'          => $channel,
                        'currency'         => 'IDR',
                        'description'      => $data['description'] ?? '',
                    ],
                ];
            }

            // Error handling
            $error = $response->json();
            Log::error('DOKU Direct payment creation failed', [
                'channel'     => $channel,
                'status'      => $response->status(),
                'error'       => $error,
                'external_id' => $data['external_id'],
            ]);

            return [
                'success'    => false,
                'error'      => $error['message'][0] ?? $error['error']['message'] ?? 'Failed to create payment',
                'error_code' => $response->status(),
                'details'    => $error,
            ];
        } catch (Exception $e) {
            Log::error('DokuService Direct Payment Exception', [
                'channel'     => $channel,
                'message'     => $e->getMessage(),
                'trace'       => $e->getTraceAsString(),
                'external_id' => $data['external_id'] ?? 'unknown',
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Parse the Direct API response to extract VA number or payment code.
     */
    private function parseDirectResponse(array $responseData, string $channel, string $paymentMethod): array
    {
        $result = [
            'virtual_account' => null,
            'payment_code'    => null,
            'expired_date'    => null,
            'qr_code'         => null,
        ];

        // Try multiple possible response structures (DOKU can vary)
        // Structure 1: { virtual_account_info: { virtual_account_number: "..." } }
        if (isset($responseData['virtual_account_info']['virtual_account_number'])) {
            $result['virtual_account'] = $responseData['virtual_account_info']['virtual_account_number'];
        }

        // Structure 2: { virtual_account_number: "..." }
        if (isset($responseData['virtual_account_number'])) {
            $result['virtual_account'] = $responseData['virtual_account_number'];
        }

        // Structure 3: For retail – { online_to_offline_info: { payment_code: "..." } }
        if (isset($responseData['online_to_offline_info']['payment_code'])) {
            $result['payment_code'] = $responseData['online_to_offline_info']['payment_code'];
        }

        // Structure 4: { payment_code: "..." }
        if (isset($responseData['payment_code'])) {
            $result['payment_code'] = $responseData['payment_code'];
        }

        // Structure 5: QRIS { qr_code: "..." } or { qr_string: "..." }
        if (isset($responseData['qr_code'])) {
            $result['qr_code'] = $responseData['qr_code'];
        } elseif (isset($responseData['qr_string'])) {
            $result['qr_code'] = $responseData['qr_string'];
        } elseif (isset($responseData['qris_info']['qr_code'])) {
            $result['qr_code'] = $responseData['qris_info']['qr_code'];
        } elseif (isset($responseData['qris_info']['qr_string'])) {
            $result['qr_code'] = $responseData['qris_info']['qr_string'];
        }

        // Expired date
        if (isset($responseData['virtual_account_info']['expired_date'])) {
            $result['expired_date'] = $responseData['virtual_account_info']['expired_date'];
        } elseif (isset($responseData['online_to_offline_info']['expired_date'])) {
            $result['expired_date'] = $responseData['online_to_offline_info']['expired_date'];
        } elseif (isset($responseData['expired_date'])) {
            $result['expired_date'] = $responseData['expired_date'];
        }

        // If still null for retail channels, try alternative keys
        if (in_array($channel, ['ALFAMART', 'INDOMARET'])) {
            if (empty($result['payment_code']) && isset($responseData['virtual_account_info']['virtual_account_number'])) {
                $result['payment_code'] = $responseData['virtual_account_info']['virtual_account_number'];
            }
        }

        return $result;
    }

    /**
     * Fallback: Create a DOKU Checkout Link payment.
     */
    private function createCheckoutPayment(array $data): array
    {
        try {
            $targetPath = self::CHECKOUT_PATH;
            $requestId  = bin2hex(random_bytes(16));
            $timestamp  = gmdate('Y-m-d\TH:i:s\Z');

            $body = [
                'order' => [
                    'amount'         => (int) round($data['amount']),
                    'invoice_number' => $data['external_id'],
                    'currency'       => config('doku.currency', 'IDR'),
                    'callback_url'   => $data['success_redirect_url'] ?? config('app.url') . '/payment/success',
                ],
                'payment' => [
                    'payment_due_date' => config('doku.payment_due_date', 1440),
                ],
                'customer' => [
                    'name'  => $data['customer_name'] ?? 'Customer',
                    'email' => $data['customer_email'] ?? 'customer@example.com',
                    'phone' => $data['customer_phone'] ?? '081234567890',
                ],
            ];

            $jsonBody  = json_encode($body);
            $signature = $this->generateSignature($requestId, $timestamp, $targetPath, $jsonBody);
            $headers   = $this->buildHeaders($requestId, $timestamp, $signature);

            Log::info('Creating DOKU Checkout payment (fallback)', [
                'request_id'  => $requestId,
                'external_id' => $data['external_id'],
                'amount'      => $data['amount'],
            ]);

            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->withBody($jsonBody, 'application/json')
                ->post($this->baseUrl . $targetPath);

            Log::info('DOKU Checkout API Response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            if ($response->successful()) {
                $responseData = $response->json();

                $paymentUrl  = $responseData['response']['payment']['url']
                    ?? $responseData['payment']['url']
                    ?? null;
                $tokenId     = $responseData['response']['payment']['token_id']
                    ?? $responseData['payment']['token_id']
                    ?? null;
                $expiredDate = $responseData['response']['payment']['expired_date']
                    ?? $responseData['payment']['expired_date']
                    ?? null;
                $orderId     = $responseData['response']['order']['invoice_number']
                    ?? $responseData['order']['invoice_number']
                    ?? $data['external_id'];

                return [
                    'success' => true,
                    'data'    => [
                        'payment_id'  => $tokenId ?? $requestId,
                        'invoice_id'  => $tokenId ?? $requestId,
                        'external_id' => $orderId,
                        'status'      => 'pending',
                        'payment_url' => $paymentUrl,
                        'invoice_url' => $paymentUrl,
                        'amount'      => (int) round($data['amount']),
                        'expired_at'  => $expiredDate
                            ? $this->parseDokuDate($expiredDate)
                            : now()->addHours(24)->toIso8601String(),
                        'currency'    => 'IDR',
                        'description' => $data['description'] ?? '',
                    ],
                ];
            }

            $error = $response->json();
            Log::error('DOKU Checkout creation failed', [
                'status'      => $response->status(),
                'error'       => $error,
                'external_id' => $data['external_id'],
            ]);

            return [
                'success'    => false,
                'error'      => $error['error']['message'] ?? $error['message'] ?? 'Failed to create checkout',
                'error_code' => $error['error']['code'] ?? null,
                'details'    => $error,
            ];
        } catch (Exception $e) {
            Log::error('DokuService Checkout Exception', [
                'message'     => $e->getMessage(),
                'trace'       => $e->getTraceAsString(),
                'external_id' => $data['external_id'] ?? 'unknown',
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Get "How to Pay" instructions per channel.
     */
    private function getHowToPay(string $channel): array
    {
        $instructions = [
            'BRI' => [
                'ATM BRI' => [
                    'Masukkan kartu ATM dan PIN Anda',
                    'Pilih menu "Transaksi Lain"',
                    'Pilih "Pembayaran"',
                    'Pilih "Lainnya"',
                    'Pilih "BRIVA"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'Mobile Banking BRI (BRImo)' => [
                    'Login ke aplikasi BRImo',
                    'Pilih "BRIVA"',
                    'Masukkan Nomor Virtual Account',
                    'Masukkan nominal pembayaran',
                    'Masukkan PIN',
                    'Konfirmasi pembayaran',
                ],
                'Internet Banking BRI' => [
                    'Login ke Internet Banking BRI',
                    'Pilih "Pembayaran"',
                    'Pilih "BRIVA"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'BNI' => [
                'ATM BNI' => [
                    'Masukkan kartu ATM dan PIN Anda',
                    'Pilih menu "Lain"',
                    'Pilih "Transfer"',
                    'Pilih "Ke Rekening BNI"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'Mobile Banking BNI' => [
                    'Login ke aplikasi BNI Mobile Banking',
                    'Pilih "Transfer"',
                    'Pilih "Virtual Account Billing"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'CIMB' => [
                'ATM CIMB Niaga' => [
                    'Masukkan kartu ATM dan PIN',
                    'Pilih "Pembayaran" → "Lanjut"',
                    'Pilih "Virtual Account"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'OCTO Mobile (CIMB Niaga)' => [
                    'Login ke aplikasi OCTO Mobile',
                    'Pilih "Transfer"',
                    'Pilih "CASA (Tabungan)"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'BSI' => [
                'ATM BSI' => [
                    'Masukkan kartu ATM dan PIN',
                    'Pilih "Bayar/Beli"',
                    'Pilih "e-Commerce"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'BSI Mobile' => [
                    'Login ke BSI Mobile',
                    'Pilih "Bayar"',
                    'Pilih "e-Commerce"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'BJB' => [
                'ATM BJB' => [
                    'Masukkan kartu ATM dan PIN',
                    'Pilih "Pembayaran"',
                    'Pilih "Virtual Account"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'BJB Digi' => [
                    'Login ke BJB Digi',
                    'Pilih "Pembayaran"',
                    'Pilih "Virtual Account"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'BTN' => [
                'ATM BTN' => [
                    'Masukkan kartu ATM dan PIN',
                    'Pilih "Pembayaran" atau "Payment"',
                    'Pilih "Virtual Account"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
                'BTN Mobile' => [
                    'Login ke BTN Mobile',
                    'Pilih "Pembayaran"',
                    'Pilih "Virtual Account"',
                    'Masukkan Nomor Virtual Account',
                    'Konfirmasi pembayaran',
                ],
            ],
            'ALFAMART' => [
                'Alfamart / Alfamidi' => [
                    'Catat/screenshot kode pembayaran',
                    'Kunjungi gerai Alfamart / Alfamidi terdekat',
                    'Beritahu kasir bahwa Anda ingin membayar "DOKU"',
                    'Berikan kode pembayaran kepada kasir',
                    'Bayar sesuai dengan nominal tagihan',
                    'Simpan struk pembayaran sebagai bukti',
                ],
            ],
            'INDOMARET' => [
                'Indomaret' => [
                    'Catat/screenshot kode pembayaran',
                    'Kunjungi gerai Indomaret terdekat',
                    'Beritahu kasir bahwa Anda ingin membayar "DOKU"',
                    'Berikan kode pembayaran kepada kasir',
                    'Bayar sesuai dengan nominal tagihan',
                    'Simpan struk pembayaran sebagai bukti',
                ],
            ],
        ];

        return $instructions[$channel] ?? [];
    }

    // ------------------------------------------------------------------
    //  Other methods
    // ------------------------------------------------------------------

    /**
     * Get checkout/payment status (local DB lookup – status updated via webhook).
     */
    public function getInvoiceStatus(string $invoiceId): array
    {
        Log::info('DOKU getInvoiceStatus called (webhook-driven)', [
            'invoice_id' => $invoiceId,
        ]);

        return [
            'success' => false,
            'error'   => 'DOKU status updates are handled via webhook notifications',
        ];
    }

    /**
     * Cancel / void a payment.
     */
    public function cancelInvoice(string $invoiceId): array
    {
        Log::info('DOKU cancelInvoice called – updating local status only', [
            'invoice_id' => $invoiceId,
        ]);

        return [
            'success' => true,
            'data'    => ['status' => 'CANCELLED'],
        ];
    }

    /**
     * Verify the DOKU webhook signature.
     */
    public function verifyWebhookSignature(string $receivedSignature, string $rawBody, array $headers = []): bool
    {
        try {
            $receivedHash = str_replace('HMACSHA256=', '', $receivedSignature);

            $digest = base64_encode(hash('sha256', $rawBody, true));

            $clientId           = $headers['Client-Id'] ?? $headers['client-id'] ?? $this->clientId;
            $requestId          = $headers['Request-Id'] ?? $headers['request-id'] ?? '';
            $requestTimestamp   = $headers['Request-Timestamp'] ?? $headers['request-timestamp'] ?? '';
            $notifyPath         = parse_url(config('doku.notification_url', ''), PHP_URL_PATH) ?: '/api/webhooks/doku';

            $signatureComponent = implode("\n", [
                "Client-Id:{$clientId}",
                "Request-Id:{$requestId}",
                "Request-Timestamp:{$requestTimestamp}",
                "Request-Target:{$notifyPath}",
                "Digest:{$digest}",
            ]);

            $expectedHash = base64_encode(hash_hmac('sha256', $signatureComponent, $this->secretKey, true));
            $isValid      = hash_equals($expectedHash, $receivedHash);

            Log::info('DOKU webhook signature verification', ['is_valid' => $isValid]);
            return $isValid;
        } catch (Exception $e) {
            Log::error('DOKU webhook verification error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get supported payment methods.
     */
    public function getSupportedPaymentMethods(): array
    {
        return [
            'success' => true,
            'data'    => [
                'virtual_account' => config('doku.payment_methods.virtual_account', []),
                'retail'          => config('doku.payment_methods.retail', []),
            ],
        ];
    }

    /**
     * Test connection to DOKU API.
     */
    public function testConnection(): array
    {
        try {
            $targetPath = self::CHECKOUT_PATH;
            $requestId  = bin2hex(random_bytes(16));
            $timestamp  = gmdate('Y-m-d\TH:i:s\Z');

            $body = [
                'order' => [
                    'amount'         => 10000,
                    'invoice_number' => 'TEST_' . time(),
                    'currency'       => 'IDR',
                ],
                'payment' => [
                    'payment_due_date' => 5,
                ],
            ];

            $jsonBody  = json_encode($body);
            $signature = $this->generateSignature($requestId, $timestamp, $targetPath, $jsonBody);
            $headers   = $this->buildHeaders($requestId, $timestamp, $signature);

            $response = Http::withHeaders($headers)
                ->timeout(10)
                ->withBody($jsonBody, 'application/json')
                ->post($this->baseUrl . $targetPath);

            if ($response->successful() || $response->status() < 500) {
                return [
                    'success' => true,
                    'message' => 'Connection to DOKU API successful',
                ];
            }

            return [
                'success' => false,
                'error'   => 'Failed to connect to DOKU API (HTTP ' . $response->status() . ')',
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Parse DOKU date format (YYYYMMDDHHmmss) → ISO-8601 string.
     */
    private function parseDokuDate(string $dokuDate): string
    {
        try {
            if (strlen($dokuDate) === 14 && is_numeric($dokuDate)) {
                $dt = Carbon::createFromFormat('YmdHis', $dokuDate, 'Asia/Jakarta');
                return $dt->toIso8601String();
            }
            return Carbon::parse($dokuDate)->toIso8601String();
        } catch (Exception $e) {
            return now()->addHours(24)->toIso8601String();
        }
    }
}
