<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;

class CartController extends Controller
{
    /**
     * Mendapatkan keranjang pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Menggunakan caching untuk performa
        $cacheKey = 'cart_' . $user->id;
        $cartData = Cache::remember($cacheKey, 60, function() use ($user) {
            // Cek apakah pengguna memiliki keranjang
            $cart = Cart::where('user_id', $user->id)->first();

            if (!$cart) {
                // Buat keranjang baru jika belum ada
                $cart = Cart::create([
                    'user_id' => $user->id
                ]);
            }

            $cartItems = $cart->items()->with(['product', 'product.category', 'product.seller', 'variant'])->get();

            // Hitung total harga
            $totalPrice = 0;
            $validItems = [];
            $invalidItems = [];

            foreach ($cartItems as $item) {
                $product = $item->product;

                if (!$product || !$product->aktif) {
                    $invalidItems[] = [
                        'id' => $item->id,
                        'product_name' => $product->nama ?? '-',
                        'reason' => 'Produk tidak aktif'
                    ];

                    $item->delete();
                    continue;
                }

                if ($item->variant) {
                    if (!$item->variant->aktif || $item->variant->stok <= 0) {
                        $invalidItems[] = [
                            'id' => $item->id,
                            'product_name' => $product->nama,
                            'variant_name' => $item->variant->nama,
                            'reason' => $item->variant->stok <= 0 ? 'Stok varian habis' : 'Varian tidak aktif'
                        ];

                        $item->delete();
                        continue;
                    }

                    if ($item->jumlah > $item->variant->stok) {
                        $item->jumlah = $item->variant->stok;
                        $item->save();
                    }

                    // Normalized fields for frontend (cart/checkout) to avoid price fallback issues.
                    $item->setAttribute('selected_variant', $item->variant);
                    $item->setAttribute('variant_name', $item->variant->nama);
                    $item->setAttribute('unit_price', (float) $item->variant->harga);
                    $item->setAttribute('available_stock', (int) $item->variant->stok);

                    $totalPrice += $item->subtotal;
                    $validItems[] = $item;
                    continue;
                }

                $productHasActiveVariants = $product->variants()->where('aktif', true)->exists();
                if ($productHasActiveVariants) {
                    $invalidItems[] = [
                        'id' => $item->id,
                        'product_name' => $product->nama,
                        'reason' => 'Produk ini memiliki varian aktif. Silakan pilih varian terlebih dahulu.'
                    ];

                    $item->delete();
                    continue;
                }

                // Fallback: produk tanpa varian
                if ($product->stok <= 0) {
                    $invalidItems[] = [
                        'id' => $item->id,
                        'product_name' => $product->nama,
                        'reason' => 'Stok habis'
                    ];

                    $item->delete();
                    continue;
                }

                if ($item->jumlah > $product->stok) {
                    $item->jumlah = $product->stok;
                    $item->save();
                }

                // Normalized fallback fields for non-variant products.
                $item->setAttribute('selected_variant', null);
                $item->setAttribute('variant_name', null);
                $item->setAttribute('unit_price', (float) $product->harga);
                $item->setAttribute('available_stock', (int) $product->stok);

                $totalPrice += $item->subtotal;
                $validItems[] = $item;
            }

            return [
                'cart' => [
                    'id' => $cart->id,
                    'total_price' => $totalPrice,
                    'item_count' => count($validItems),
                    'formatted_total' => 'Rp ' . number_format($totalPrice, 0, ',', '.')
                ],
                'items' => $validItems,
                'invalid_items' => $invalidItems
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $cartData
        ]);
    }

    /**
     * Menambahkan produk ke keranjang.
     * Catatan: Tidak mengurangi stok, hanya memeriksa ketersediaan
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'produk_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $productId = $request->produk_id;
        $variantId = $request->input('product_variant_id');
        $quantity = $request->jumlah;

        // Lock product for consistent read (prevents race conditions)
        $product = DB::transaction(function() use ($productId) {
            return Product::lockForUpdate()->find($productId);
        });

        // Cek ketersediaan produk induk
        if (!$product || !$product->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak tersedia'
            ], 400);
        }

        // Mencegah penjual membeli produknya sendiri
        if ((int) $product->penjual_id === (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat membeli produk dari toko Anda sendiri'
            ], 400);
        }

        $productHasActiveVariants = $product->variants()->where('aktif', true)->exists();
        if ($productHasActiveVariants && $variantId === null) {
            return response()->json([
                'success' => false,
                'message' => 'Produk ini memiliki varian. Silakan pilih varian terlebih dahulu.'
            ], 400);
        }

        $variant = null;
        if ($variantId !== null) {
            $variant = DB::transaction(function () use ($variantId) {
                return ProductVariant::lockForUpdate()->find($variantId);
            });

            if (!$variant || (int) $variant->product_id !== (int) $product->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Varian tidak valid untuk produk ini'
                ], 400);
            }

            if (!$variant->aktif || $variant->stok <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Varian tidak tersedia'
                ], 400);
            }
        } elseif ($product->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak tersedia'
            ], 400);
        }

        // Cek jumlah yang tersedia
        $availableStock = $variant ? $variant->stok : $product->stok;

        if ($quantity > $availableStock) {
            return response()->json([
                'success' => false,
                'message' => $variant ? 'Jumlah melebihi stok varian tersedia' : 'Jumlah melebihi stok tersedia',
                'data' => [
                    'available_stock' => $availableStock
                ]
            ], 400);
        }

        // Cek atau buat keranjang
        $cart = Cart::firstOrCreate([
            'user_id' => $user->id
        ]);

        // Cek apakah produk sudah ada di keranjang
        $cartItem = CartItem::where('keranjang_id', $cart->id)
                            ->where('produk_id', $productId)
                            ->where('product_variant_id', $variantId)
                            ->first();

        if ($cartItem) {
            // Jika sudah ada, update jumlah
            $newQuantity = $cartItem->jumlah + $quantity;

            // Pastikan tidak melebihi stok
            if ($newQuantity > $availableStock) {
                $newQuantity = $availableStock;
            }

            $cartItem->jumlah = $newQuantity;
            $cartItem->save();

            $message = 'Produk berhasil diperbarui dalam keranjang';
        } else {
            // Jika belum ada, tambahkan item baru
            $cartItem = CartItem::create([
                'keranjang_id' => $cart->id,
                'produk_id' => $productId,
                'product_variant_id' => $variantId,
                'jumlah' => $quantity
            ]);

            $message = 'Produk berhasil ditambahkan ke keranjang';
        }

        $cartItem->load(['product', 'product.category', 'product.seller', 'variant']);

        // Soft reservation for 15 minutes (optional)
        // Cache::put('reserved_product_'.$product->id.'_'.$quantity, $user->id, 15*60);

        // Hapus cache keranjang untuk refresh data
        Cache::forget('cart_' . $user->id);

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $cartItem
        ]);
    }

    /**
     * Mengubah jumlah item dalam keranjang.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CartItem  $cartItem
     * @return \Illuminate\Http\Response
     */
    public function updateCartItem(Request $request, $cartItemId)
    {
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Pastikan item keranjang milik pengguna
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang tidak ditemukan'
            ], 404);
        }

        $cartItem = CartItem::where('id', $cartItemId)
                           ->where('keranjang_id', $cart->id)
                           ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item tidak ditemukan'
            ], 404);
        }

        // Lock product for consistent read
        $product = DB::transaction(function() use ($cartItem) {
            return Product::lockForUpdate()->find($cartItem->produk_id);
        });

        $variant = null;
        if ($cartItem->product_variant_id) {
            $variant = DB::transaction(function() use ($cartItem) {
                return ProductVariant::lockForUpdate()->find($cartItem->product_variant_id);
            });
        }

        // Cek ketersediaan produk
        if (!$product || !$product->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak tersedia'
            ], 400);
        }

        if ($variant && (!$variant->aktif || $variant->stok <= 0)) {
            return response()->json([
                'success' => false,
                'message' => 'Varian tidak tersedia'
            ], 400);
        }

        $productHasActiveVariants = $product->variants()->where('aktif', true)->exists();
        if (!$variant && $productHasActiveVariants) {
            return response()->json([
                'success' => false,
                'message' => 'Produk ini memiliki varian. Silakan pilih varian terlebih dahulu.'
            ], 400);
        }

        if (!$variant && $product->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak tersedia'
            ], 400);
        }

        // Cek jumlah yang tersedia
        $quantity = $request->jumlah;
        $availableStock = $variant ? $variant->stok : $product->stok;

        if ($quantity > $availableStock) {
            return response()->json([
                'success' => false,
                'message' => $variant ? 'Jumlah melebihi stok varian tersedia' : 'Jumlah melebihi stok tersedia',
                'data' => [
                    'available_stock' => $availableStock
                ]
            ], 400);
        }

        // Update jumlah
        $cartItem->jumlah = $quantity;
        $cartItem->save();
        $cartItem->load(['product', 'product.category', 'product.seller', 'variant']);

        // Hapus cache keranjang
        Cache::forget('cart_' . $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Item keranjang berhasil diperbarui',
            'data' => $cartItem
        ]);
    }

    /**
     * Menghapus item dari keranjang.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CartItem  $cartItem
     * @return \Illuminate\Http\Response
     */
    public function removeFromCart(Request $request, $cartItemId)
    {
        // Pastikan item keranjang milik pengguna
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang tidak ditemukan'
            ], 404);
        }

        $cartItem = CartItem::where('id', $cartItemId)
                           ->where('keranjang_id', $cart->id)
                           ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item tidak ditemukan'
            ], 404);
        }

        // Hapus item
        $cartItem->delete();

        // Hapus cache keranjang
        Cache::forget('cart_' . $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang'
        ]);
    }

    /**
     * Mengosongkan keranjang.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function clearCart(Request $request)
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();

        if ($cart) {
            $cart->items()->delete();
            // Hapus cache keranjang
            Cache::forget('cart_' . $user->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan'
        ]);
    }
}

