<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    private $projectId;
    private $credentialsPath;

    public function __construct()
    {
        $this->projectId = env('FIREBASE_PROJECT_ID');
        $this->credentialsPath = storage_path('app/firebase-credentials.json');
    }

    /**
     * Get OAuth2 token for Firebase HTTP v1 API
     */
    private function getAccessToken()
    {
        try {
            if (!file_exists($this->credentialsPath)) {
                Log::error('FCM: Firebase credentials file not found at ' . $this->credentialsPath);
                return null;
            }

            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
            $credentials = new ServiceAccountCredentials($scopes, $this->credentialsPath);
            $token = $credentials->fetchAuthToken();

            return $token['access_token'] ?? null;
        } catch (\Exception $e) {
            Log::error('FCM: Failed to get access token', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Send push notification to a specific FCM token
     *
     * @param string $token Device FCM token
     * @param string $title Notification title
     * @param string $body Notification body
     * @param array $data Additional data payload
     * @return bool
     */
    public function sendNotification($token, $title, $body, $data = [])
    {
        if (empty($token)) {
            return false;
        }

        try {
            $accessToken = $this->getAccessToken();
            
            if (!$accessToken) {
                return false;
            }

            $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

            $message = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                        'image' => asset('images/logo-iwakmart.png')
                    ],
                    'data' => $data,
                ]
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, $message);

            if ($response->successful()) {
                Log::info('FCM: Notification sent successfully', ['token' => $token, 'title' => $title]);
                return true;
            } else {
                Log::error('FCM: Failed to send notification', [
                    'response' => $response->json(),
                    'token' => $token
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('FCM: Exception when sending notification', [
                'error' => $e->getMessage(),
                'token' => $token
            ]);
            return false;
        }
    }
}
