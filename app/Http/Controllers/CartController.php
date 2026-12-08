<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Tampilkan halaman cart
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())
                     ->with('product')
                     ->get();
        
        $totalPrice = $carts->sum(function($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return view('cart.index', compact('carts', 'totalPrice'));
    }

    // Tambah produk ke cart
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;
        $userId = Auth::id();

        // Cek apakah produk udah ada di cart user ini
        $cart = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

        if ($cart) {
            // Kalau udah ada, tambah quantity-nya aja
            $cart->quantity += $quantity;
            $cart->save();
        } else {
            // Kalau belum ada, bikin baru
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function buyNow(Request $request, $id)
{
    $userId = auth()->id();
    $productId = $id;
    $quantity = $request->input('quantity', 1);

    // Cek apakah produk sudah ada di keranjang user
    $cartItem = Cart::where('user_id', $userId)
                                ->where('product_id', $productId)
                                ->first();

    if ($cartItem) {
        // Jika sudah ada, tambahkan kuantitasnya
        $cartItem->update([
            'quantity' => $cartItem->quantity + $quantity
        ]);
    } else {
        // Jika belum ada, buat data keranjang baru
        Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }

    // Langsung arahkan ke halaman keranjang
    return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}

    // Update quantity
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->quantity = $request->quantity;
        $cart->save();

        return redirect()->back()->with('success', 'Keranjang diupdate!');
    }

    // Hapus item dari cart
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->delete();

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    // Kosongkan semua cart
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->back()->with('success', 'Keranjang dikosongkan!');
    }
}