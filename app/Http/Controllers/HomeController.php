<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 5 produk unggulan saja
        $featuredProducts = Product::where('is_active', true)
                                    ->where('is_featured', true)
                                    ->with('category')
                                    ->latest()
                                    ->take(5)
                                    ->get();
        
        return view('home', compact('featuredProducts'));
    }
}