<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductCartOrderVariantFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'pembeli', 'penjual_biasa', 'pengepul', 'pemilik_tambak'] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }
    }

    public function test_seller_can_create_product_with_variants_and_synced_base_stock_price(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $category = Category::create([
            'nama' => 'Ikan Segar',
            'aktif' => true,
        ]);

        $payload = [
            'nama' => 'Lele Premium',
            'kategori_id' => $category->id,
            'deskripsi' => 'Produk test varian',
            'berat' => 1,
            'jenis_ikan' => 'ikan air tawar',
            'aktif' => true,
            'use_variants' => true,
            'variants' => [
                ['nama' => 'kecil', 'harga' => 12000, 'stok' => 5],
                ['nama' => 'besar', 'harga' => 18000, 'stok' => 3],
            ],
        ];

        $response = $this->actingAs($seller, 'sanctum')
            ->postJson('/api/seller/products', $payload);

        $response->assertCreated();
        $response->assertJsonPath('success', true);

        $productId = $response->json('data.id');
        $this->assertNotNull($productId);

        $product = Product::with('variants')->findOrFail($productId);

        $this->assertCount(2, $product->variants);
        $this->assertSame(8, (int) $product->stok);
        $this->assertSame(12000.0, (float) $product->harga);
    }

    public function test_checkout_persists_variant_snapshot_to_order_item(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Seafood',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Udang Laut',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk test checkout varian',
            'harga' => 12000,
            'stok' => 8,
            'berat' => 1,
            'jenis_ikan' => 'ikan air laut',
            'aktif' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'kecil',
            'harga' => 12000,
            'stok' => 8,
            'aktif' => true,
        ]);

        $addToCartResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/cart', [
            'produk_id' => $product->id,
            'product_variant_id' => $variant->id,
            'jumlah' => 2,
        ]);

        $addToCartResponse->assertOk();
        $addToCartResponse->assertJsonPath('success', true);

        $address = Address::create([
            'user_id' => $buyer->id,
            'label' => 'Rumah',
            'nama_penerima' => 'Buyer Test',
            'telepon' => '081234567890',
            'alamat_lengkap' => 'Jl. Test No. 1',
            'provinsi' => 'Jawa Timur',
            'kota' => 'Surabaya',
            'kecamatan' => 'Wonokromo',
            'kode_pos' => '60243',
            'utama' => true,
        ]);

        $checkoutResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/orders/checkout', [
            'alamat_id' => $address->id,
            'metode_pengiriman' => 'kurir',
            'biaya_kirim' => 0,
            'metode_pembayaran' => 'manual',
            'catatan' => 'Checkout test',
        ]);

        $checkoutResponse->assertStatus(201);
        $checkoutResponse->assertJsonPath('success', true);

        $this->assertDatabaseHas('order_items', [
            'produk_id' => $product->id,
            'product_variant_id' => $variant->id,
            'nama_varian' => 'kecil',
            'harga' => 12000,
            'jumlah' => 2,
        ]);

        $variant->refresh();
        $this->assertSame(6, (int) $variant->stok);
    }

    public function test_seller_can_turn_off_variant_mode_when_updating_product(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $category = Category::create([
            'nama' => 'Ikan Air Tawar',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Nila Variatif',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk awal dengan varian',
            'harga' => 10000,
            'stok' => 10,
            'berat' => 1,
            'jenis_ikan' => 'ikan air tawar',
            'aktif' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'kecil',
            'harga' => 10000,
            'stok' => 6,
            'aktif' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'besar',
            'harga' => 15000,
            'stok' => 4,
            'aktif' => true,
        ]);

        $response = $this->actingAs($seller, 'sanctum')
            ->putJson('/api/seller/products/' . $product->id, [
                'nama' => 'Nila Non Varian',
                'kategori_id' => $category->id,
                'deskripsi' => 'Mode non varian',
                'harga' => 21000,
                'stok' => 12,
                'berat' => 1,
                'jenis_ikan' => 'ikan air tawar',
                'aktif' => true,
                'use_variants' => false,
            ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'nama' => 'Nila Non Varian',
            'harga' => 21000,
            'stok' => 12,
        ]);

        $this->assertDatabaseCount('product_variants', 0);
    }

    public function test_cart_update_rejects_quantity_above_variant_stock(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Ikan Laut',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Kakap Merah',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk untuk uji cart',
            'harga' => 30000,
            'stok' => 3,
            'berat' => 1,
            'jenis_ikan' => 'ikan air laut',
            'aktif' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'sedang',
            'harga' => 32000,
            'stok' => 3,
            'aktif' => true,
        ]);

        $addToCartResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/cart', [
            'produk_id' => $product->id,
            'product_variant_id' => $variant->id,
            'jumlah' => 1,
        ]);

        $addToCartResponse->assertOk();
        $cartItemId = $addToCartResponse->json('data.id');
        $this->assertNotNull($cartItemId);

        $updateResponse = $this->actingAs($buyer, 'sanctum')->putJson('/api/cart/' . $cartItemId, [
            'jumlah' => 9,
        ]);

        $updateResponse->assertStatus(400);
        $updateResponse->assertJsonPath('success', false);
        $updateResponse->assertJsonPath('data.available_stock', 3);
    }

    public function test_seller_cannot_create_product_with_duplicate_variant_names(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $category = Category::create([
            'nama' => 'Ikan Duplikat',
            'aktif' => true,
        ]);

        $response = $this->actingAs($seller, 'sanctum')
            ->postJson('/api/seller/products', [
                'nama' => 'Lele Duplikat Varian',
                'kategori_id' => $category->id,
                'deskripsi' => 'Uji nama varian duplikat',
                'berat' => 1,
                'jenis_ikan' => 'ikan air tawar',
                'aktif' => true,
                'use_variants' => true,
                'variants' => [
                    ['nama' => 'kecil', 'harga' => 12000, 'stok' => 2],
                    ['nama' => 'kecil', 'harga' => 13000, 'stok' => 3],
                ],
            ]);

        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Validasi gagal');
    }

    public function test_add_to_cart_rejects_inactive_variant(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Ikan Nonaktif',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Bandeng Nonaktif',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk varian nonaktif',
            'harga' => 25000,
            'stok' => 4,
            'berat' => 1,
            'jenis_ikan' => 'ikan air laut',
            'aktif' => true,
        ]);

        $inactiveVariant = ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'besar',
            'harga' => 27000,
            'stok' => 4,
            'aktif' => false,
        ]);

        $response = $this->actingAs($buyer, 'sanctum')->postJson('/api/cart', [
            'produk_id' => $product->id,
            'product_variant_id' => $inactiveVariant->id,
            'jumlah' => 1,
        ]);

        $response->assertStatus(400);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Varian tidak tersedia');
    }

    public function test_checkout_rejects_cart_item_when_variant_becomes_inactive(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Ikan Hilang Varian',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Tuna Checkout',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Uji varian nonaktif di checkout',
            'harga' => 40000,
            'stok' => 6,
            'berat' => 1,
            'jenis_ikan' => 'ikan air laut',
            'aktif' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'sedang',
            'harga' => 42000,
            'stok' => 6,
            'aktif' => true,
        ]);

        $addToCartResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/cart', [
            'produk_id' => $product->id,
            'product_variant_id' => $variant->id,
            'jumlah' => 2,
        ]);

        $addToCartResponse->assertOk();

        $address = Address::create([
            'user_id' => $buyer->id,
            'label' => 'Rumah',
            'nama_penerima' => 'Buyer Test',
            'telepon' => '081234567890',
            'alamat_lengkap' => 'Jl. Test No. 2',
            'provinsi' => 'Jawa Timur',
            'kota' => 'Surabaya',
            'kecamatan' => 'Wonokromo',
            'kode_pos' => '60243',
            'utama' => true,
        ]);

        $variant->update(['aktif' => false]);

        $checkoutResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/orders/checkout', [
            'alamat_id' => $address->id,
            'metode_pengiriman' => 'kurir',
            'biaya_kirim' => 0,
            'metode_pembayaran' => 'manual',
            'catatan' => 'Checkout varian nonaktif',
        ]);

        $checkoutResponse->assertStatus(400);
        $checkoutResponse->assertJsonPath('success', false);
        $checkoutResponse->assertJsonPath('message', 'Beberapa item tidak valid');
    }

    public function test_add_to_cart_requires_variant_when_product_has_active_variants(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Ikan Wajib Varian',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Nila Wajib Varian',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk dengan varian aktif',
            'harga' => 25000,
            'stok' => 100,
            'berat' => 1,
            'jenis_ikan' => 'ikan air tawar',
            'aktif' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'kecil',
            'harga' => 25000,
            'stok' => 50,
            'aktif' => true,
        ]);

        $response = $this->actingAs($buyer, 'sanctum')->postJson('/api/cart', [
            'produk_id' => $product->id,
            'jumlah' => 1,
        ]);

        $response->assertStatus(400);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Produk ini memiliki varian. Silakan pilih varian terlebih dahulu.');
    }

    public function test_checkout_rejects_legacy_cart_item_without_variant_for_variant_product(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $buyer = User::factory()->create();
        $buyer->syncRoles(['pembeli']);

        $category = Category::create([
            'nama' => 'Ikan Legacy Cart',
            'aktif' => true,
        ]);

        $product = Product::create([
            'nama' => 'Nila Legacy',
            'kategori_id' => $category->id,
            'penjual_id' => $seller->id,
            'deskripsi' => 'Produk varian untuk legacy cart item',
            'harga' => 25000,
            'stok' => 100,
            'berat' => 1,
            'jenis_ikan' => 'ikan air tawar',
            'aktif' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'nama' => 'sedang',
            'harga' => 35000,
            'stok' => 50,
            'aktif' => true,
        ]);

        $cart = Cart::create([
            'user_id' => $buyer->id,
        ]);

        CartItem::create([
            'keranjang_id' => $cart->id,
            'produk_id' => $product->id,
            'product_variant_id' => null,
            'jumlah' => 1,
        ]);

        $address = Address::create([
            'user_id' => $buyer->id,
            'label' => 'Rumah',
            'nama_penerima' => 'Buyer Test',
            'telepon' => '081234567890',
            'alamat_lengkap' => 'Jl. Test No. 3',
            'provinsi' => 'Jawa Timur',
            'kota' => 'Surabaya',
            'kecamatan' => 'Wonokromo',
            'kode_pos' => '60243',
            'utama' => true,
        ]);

        $checkoutResponse = $this->actingAs($buyer, 'sanctum')->postJson('/api/orders/checkout', [
            'alamat_id' => $address->id,
            'metode_pengiriman' => 'kurir',
            'biaya_kirim' => 0,
            'metode_pembayaran' => 'manual',
            'catatan' => 'Checkout legacy cart item',
        ]);

        $checkoutResponse->assertStatus(400);
        $checkoutResponse->assertJsonPath('success', false);
        $checkoutResponse->assertJsonPath('message', 'Beberapa item tidak valid');
    }
}
