<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Mendapatkan daftar kategori.
     *
     * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Category::where('aktif', true);

        // Parameter untuk menyertakan jumlah produk
        $includeProductCount = $request->has('include_product_count') && $request->boolean('include_product_count');

        if ($includeProductCount) {
            $query->withCount(['products' => function($q) {
                $q->where('aktif', true)->where('stok', '>', 0);
            }]);
        }

        $categories = $query->orderBy('nama')->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Menampilkan detail kategori.
     *
     * @param  \App\Models\Category  $category
    * @return \Illuminate\Http\JsonResponse
     */
    public function show(Category $category): JsonResponse
    {
        // Pastikan kategori aktif
        if (!$category->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        // Hitung jumlah produk
        $category->product_count = $category->products()
                                          ->where('aktif', true)
                                          ->where('stok', '>', 0)
                                          ->count();

        // Dapatkan beberapa produk terbaru dalam kategori ini
        $latestProducts = $category->products()
                                  ->with('category')
                                  ->where('aktif', true)
                                  ->where('stok', '>', 0)
                                  ->orderBy('created_at', 'desc')
                                  ->take(6)
                                  ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'category' => $category,
                'latest_products' => $latestProducts
            ]
        ]);
    }
}

