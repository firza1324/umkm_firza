<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan pagination 12 per halaman
     * dan support filter kategori
     */
    public function index(Request $request)
    {
        // Query dasar: hanya produk aktif
        $query = Product::with('category')->where('is_active', 1);
        
        // Jika ada filter kategori (bukan 'all' dan bukan kosong)
        if ($request->has('category') && $request->category != 'all' && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Pagination: 12 produk per halaman
        $products = $query->paginate(12);
        
        // Ambil semua kategori untuk tombol filter
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }
    
    /**
     * Menampilkan detail satu produk
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        
        // Query produk terkait: prioritas kategori yang sama
        $relatedProducts = Product::where('is_active', 1)
            ->where('id', '!=', $product->id)
            ->where(function($query) use ($product) {
                // Prioritaskan produk dari kategori yang sama
                $query->where('category_id', $product->category_id)
                      // Jika kurang dari 4, ambil juga produk dengan harga mirip
                      ->orWhereBetween('price', [$product->price - 100000, $product->price + 100000]);
            })
            ->inRandomOrder()
            ->limit(4)
            ->get();
        
        // Jika masih kurang dari 4, ambil produk terbaru
        if ($relatedProducts->count() < 4) {
            $additionalProducts = Product::where('is_active', 1)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id')->toArray())
                ->latest()
                ->limit(4 - $relatedProducts->count())
                ->get();
            
            $relatedProducts = $relatedProducts->merge($additionalProducts);
        }
        
        // Debug: log jumlah produk terkait (hapus setelah selesai debugging)
        Log::info('Product: ' . $product->name . ' - Related products count: ' . $relatedProducts->count());
        
        return view('products.show', compact('product', 'relatedProducts'));
    }
}