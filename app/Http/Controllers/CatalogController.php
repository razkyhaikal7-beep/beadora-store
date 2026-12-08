<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        // Query produk
        $query = Product::where('is_active', true)->with('category');

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter harga
        if ($request->filled('price_range')) {
            switch ($request->price_range) {
                case 'low':
                    $query->where('price', '<', 50000);
                    break;
                case 'medium':
                    $query->whereBetween('price', [50000, 150000]);
                    break;
                case 'high':
                    $query->where('price', '>', 150000);
                    break;
            }
        }

        // Urutan
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'popular':
                    $query->orderBy('stock', 'desc'); // simulasi popular
                    break;
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);

        return view('catalog', compact('categories', 'products'));
    }
}