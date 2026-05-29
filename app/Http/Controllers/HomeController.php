<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 8 produk terbaru untuk ditampilkan di beranda
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
        
        // Ambil semua kategori untuk filter (jika diperlukan)
        $categories = Category::all();
        
        // Ambil 4 produk best seller (produk unggulan)
        $bestProducts = Product::with('category')
            ->where('is_active', true)
            ->whereIn('name', ['California Blue', 'Hawaiian Crush', 'Enchanted', 'Sparkling Rose'])
            ->take(4)
            ->get();
        
        // Data untuk carousel (jika menggunakan carousel)
        $slides = [
            [
                'title' => 'FREE VIALS FOR EVERY PURCHASE',
                'subtitle' => 'Dapatkan vial gratis 2ml untuk setiap pembelian',
                'button' => 'Shop Now',
                'link' => '/products'
            ],
            [
                'title' => 'Fresh Picks for Summer',
                'subtitle' => 'Koleksi summer dengan aroma citrus & aquatic',
                'button' => 'Shop Now',
                'link' => '/products?category=fresh'
            ],
            [
                'title' => 'Limited Edition',
                'subtitle' => 'Mykonos x SetiawanAde - Kolaborasi spesial',
                'button' => 'Shop Now',
                'link' => '/products?category=limited'
            ],
        ];
        
        // ✅ UBAH: view('home.index') menjadi view('home')
        // Karena file home.blade.php sekarang di resources/views/home.blade.php
        return view('home', compact('featuredProducts', 'categories', 'slides', 'bestProducts'));
    }
}