<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\User\UserProfileController;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. RUTE PUBLIK (Bisa diakses siapa saja: tamu maupun yang sudah login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{id}', [ShopController::class, 'show'])->name('product.show');


// 2. RUTE KHUSUS TAMU / GUEST (Hanya bisa diakses kalau BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


// 3. RUTE KHUSUS USER / MEMBER (Wajib sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
    
// Rute Redirect Dashboard Otomatis Berdasarkan Role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $userId = auth()->id();
    $totalOrders = Order::where('user_id', $userId)->count();
    $activeOrders = Order::where('user_id', $userId)
        ->whereIn('status', ['pending', 'processing', 'shipping'])
        ->count();
    $totalSpent = Order::where('user_id', $userId)
        ->where('status', '!=', 'cancelled')
        ->sum('total_price');
    $recentOrders = Order::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    return view('user.dashboard', compact('totalOrders', 'activeOrders', 'totalSpent', 'recentOrders'));
})->middleware('auth')->name('dashboard');

    // Rute Pesanan Saya oleh User
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('user.orders');
    Route::patch('/user/orders/{id}/complete', [UserOrderController::class, 'completeOrder'])->name('user.orders.complete');

    // Rute Pengaturan Akun oleh User
    Route::get('/settings', [UserProfileController::class, 'edit'])->name('user.settings');
    Route::patch('/settings', [UserProfileController::class, 'update'])->name('user.settings.update');
    Route::put('/settings/password', [UserProfileController::class, 'updatePassword'])->name('user.password.update');
    
    Route::get('/user/notifications', [App\Http\Controllers\UserController::class, 'notifications'])->name('user.notifications');

    // Rute Keranjang Belanja
    Route::post('/cart/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buy-now');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Rute Halaman Form Pemesanan / Checkout & Pembayaran WhatsApp
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order/payment/{id}', [CheckoutController::class, 'paymentPage'])->name('order.payment');
    Route::post('/order/confirm/{id}', [CheckoutController::class, 'confirmPayment'])->name('order.confirm-payment');
});


// 4. RUTE KHUSUS ADMIN (Wajib login dan rolenya admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);

    // Rute utama orders (menangani tampil data sekaligus proses update status)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // Rute detail pesanan
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    
    // Route untuk verifikasi pembayaran admin
    Route::put('/orders/{id}/verify-payment', [OrderController::class, 'verifyPayment'])->name('orders.verify');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});