<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    // Menampilkan 5 produk termahal
    public function topProducts()
    {
        $products = Product::with('category')
            ->orderBy('price', 'desc')
            ->take(5)
            ->get();
        return view('products.top', compact('products'));
    }

    // Menampilkan produk dengan tag promo
    public function promoProducts()
    {
        $products = Product::whereHas('tags', function($q) {
            $q->where('name', 'promo');
        })->where('stock', '>', 0)->get();
        return view('products.promo', compact('products'));
    }

    // Menampilkan jumlah produk per kategori
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('products.categories', compact('categories'));
    }
}