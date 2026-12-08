<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Notification;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Jika ada kiriman order_id dari form update status, eksekusi update lalu redirect balik
        if ($request->has('order_id') && $request->has('status')) {
            $order = Order::find($request->order_id);
            if ($order) {
                $order->update([
                    'status' => $request->status
                ]);

                // KIRIM NOTIFIKASI OTOMATIS KE USER
                Notification::create([
                    'user_id' => $order->user_id,
                    'title'   => 'Status Pesanan Diperbarui',
                    'message' => 'Pesanan dengan No. Invoice ' . $order->invoice_number . ' sekarang berstatus: ' . strtoupper($order->status),
                ]);

                return redirect()->route('admin.orders.index')->with('success', 'Status pesanan #' . $order->invoice_number . ' berhasil diperbarui!');
            }
        }

        $orders = Order::with('user')->latest()->get();
        return view('admin.order.index', compact('orders'));
    }

    // Fungsi Verifikasi Pembayaran oleh Admin
    public function verifyPayment($id)
    {
        $order = Order::findOrFail($id);
        
        // Update status pembayaran jadi paid dan status pesanan jadi processing
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing', 
        ]);

        // Kirim notifikasi ke user bahwa pembayaran berhasil diverifikasi & diproses
        Notification::create([
            'user_id' => $order->user_id,
            'title'   => 'Pembayaran Dikonfirmasi!',
            'message' => 'Pembayaran untuk No. Invoice ' . $order->invoice_number . ' telah dikonfirmasi admin. Pesananmu sedang diproses!',
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi dan pesanan mulai diproses!');
    }
}