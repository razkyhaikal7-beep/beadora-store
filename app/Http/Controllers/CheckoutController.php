<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        
        // Ambil data keranjang user beserta relasi produknya
        $carts = Cart::with('product')->where('user_id', $userId)->get();

        // Jika keranjang kosong, redirect balik ke halaman keranjang
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanjaan kamu masih kosong.');
        }

        // Hitung total harga keseluruhan
        $totalPrice = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        // Kirim variabel $carts dan $totalPrice ke view checkout
        return view('checkout.index', compact('carts', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'address'        => 'required|string',
            'city'           => 'required|string',
            'payment_method' => 'required|string',
            'shipping_method'=> 'required|string',
        ]);

        $userId = auth()->id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $fullAddress = "Penerima: " . $request->customer_name . 
                       " | HP: " . $request->customer_phone . 
                       " | Alamat: " . $request->address . ", " . $request->city . 
                       " | Pengiriman: " . $request->shipping_method .  
                       ($request->notes ? " | Catatan: " . $request->notes : "");

        DB::beginTransaction();
        try {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            // 1. Buat Pesanan Utama
            $order = Order::create([
                'user_id'          => $userId,
                'invoice_number'   => $invoiceNumber,
                'total_price'      => $totalPrice,
                'status'           => 'unpaid',
                'payment_method'   => $request->payment_method,
                'shipping_address' => $fullAddress,
            ]);

            // 2. Simpan Item Pesanan & Kurangi Stok Produk Otomatis
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);

                // Kurangi stok produk di database
                $item->product->decrement('stock', $item->quantity);
            }

            // 3. Buat Notifikasi Otomatis untuk User
            Notification::create([
                'user_id' => $userId,
                'title'   => 'Pesanan Berhasil Dibuat!',
                'message' => 'Pesanan dengan invoice ' . $invoiceNumber . ' sudah masuk dan menunggu proses konfirmasi pembayaran.',
            ]);

            // 4. Kosongkan keranjang belanja
            Cart::where('user_id', $userId)->delete();

            DB::commit();

            // 5. Redirect ke halaman pembayaran
            return redirect()->route('order.payment', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    // Fungsi untuk menampilkan halaman instruksi pembayaran
    public function paymentPage($id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('checkout.payment', compact('order'));
    }

    public function confirmPayment($id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        
        // Ubah status dari unpaid menjadi pending
        $order->update([
            'status' => 'pending'
        ]);

        // Kirim notifikasi saat user konfirmasi bayar
        Notification::create([
            'user_id' => auth()->id(),
            'title'   => 'Konfirmasi Pembayaran Terkirim',
            'message' => 'Pembayaran untuk invoice ' . $order->invoice_number . ' sedang diverifikasi oleh admin.',
        ]);

        return redirect()->route('dashboard')->with('success', 'Konfirmasi pembayaran terkirim! Tim Beadora akan segera memverifikasi pesananmu.');
    }
}