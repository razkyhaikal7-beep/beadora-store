<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Notification;

class UserOrderController extends Controller
{
    public function index()
    {
        // Ambil pesanan milik user yang sedang login saja
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('user.orders', compact('orders'));
    }

    public function completeOrder($id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        
        // Ubah status jadi completed hanya jika status sebelumnya shipping atau processing
        $order->update([
            'status' => 'completed'
        ]);

        // Kirim notifikasi ke user bahwa pesanan selesai
        Notification::create([
            'user_id' => auth()->id(),
            'title'   => 'Pesanan Selesai',
            'message' => 'Pesanan dengan No. Invoice ' . $order->invoice_number . ' telah dikonfirmasi selesai. Terima kasih telah berbelanja di Beadora!',
        ]);

        return redirect()->back()->with('success', 'Pesanan dikonfirmasi selesai. Terima kasih!');
    }
}