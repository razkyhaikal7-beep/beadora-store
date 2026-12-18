<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController as MemberController;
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

// 1. RUTE PUBLIK
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{id}', [ShopController::class, 'show'])->name('product.show');
Route::redirect('/home', '/');

// 2. RUTE KHUSUS TAMU / GUEST
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'reset'])->name('password.reset.local');
});

// 3. RUTE KHUSUS USER / MEMBER
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');

    // Redirect Dashboard Otomatis Berdasarkan Role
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
    })->name('dashboard');

    // Pesanan Saya
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('user.orders');
    Route::patch('/user/orders/{id}/complete', [UserOrderController::class, 'completeOrder'])->name('user.orders.complete');

    // Pengaturan Akun & Notifikasi
    Route::get('/settings', [UserProfileController::class, 'edit'])->name('user.settings');
    Route::patch('/settings', [UserProfileController::class, 'update'])->name('user.settings.update');
    Route::put('/settings/password', [UserProfileController::class, 'updatePassword'])->name('user.password.update');
    Route::delete('/settings/account', [UserProfileController::class, 'destroy'])->name('user.account.destroy');
    Route::get('/user/notifications', [MemberController::class, 'notifications'])->name('user.notifications');

    // Keranjang Belanja (taruh /clear sebelum /{id})
    Route::post('/cart/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buy-now');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout & Konfirmasi Pembayaran
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order/payment/{id}', [CheckoutController::class, 'paymentPage'])->name('order.payment');
    Route::post('/order/confirm/{id}', [CheckoutController::class, 'confirmPayment'])->name('order.confirm-payment');
});

// 4. RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});