<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Tampilkan detail produk
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        // Ambil produk lain dari kategori yang sama (untuk rekomendasi)
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->take(4)
                                  ->get();

        return view('shop.show', compact('product', 'relatedProducts'));

        Cart::create([
            'user_id' => auth()->id(), // Mengambil ID user yang sedang login
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
        ]);
    }
}