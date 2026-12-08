<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total data untuk statistik admin
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        
        $totalUsers = User::where('role', '!=', 'admin')->count(); // Hitung total pelanggan (selain admin)

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalUsers'));
    }
}