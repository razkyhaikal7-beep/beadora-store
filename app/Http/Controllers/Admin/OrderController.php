<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.order.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);

        $data = [
            'status' => $validated['status'],
        ];

        if (in_array($validated['status'], ['processing', 'shipping', 'completed'], true)) {
            $data['payment_status'] = 'paid';
        } elseif (in_array($validated['status'], ['pending', 'cancelled'], true)) {
            $data['payment_status'] = 'unpaid';
        }

        $order->update($data);

        // Kirim notifikasi otomatis ke user jika user_id tersedia
        if ($order->user_id) {
            Notification::create([
                'user_id' => $order->user_id,
                'title'   => 'Status Pesanan Diperbarui',
                'message' => 'Pesanan dengan No. Invoice ' . ($order->invoice_number ?? '#' . $order->id) . ' sekarang berstatus: ' . strtoupper($order->status),
            ]);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Status pesanan #' . ($order->invoice_number ?? $order->id) . ' berhasil diperbarui!');
    }
}