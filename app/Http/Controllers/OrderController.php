<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);
        return view('content.orders.history', compact('orders'));
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('content.orders.payment', compact('order'));
    }

    public function confirmPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.payment', $order)->with('info', 'Status pesanan sudah diperbarui.');
        }

        if (!in_array($order->payment_method, ['bank_transfer', 'ewallet'])) {
            return redirect()->route('orders.payment', $order)->with('error', 'Metode pembayaran ini tidak memerlukan konfirmasi online.');
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('orders.index')->with('success', 'Pembayaran berhasil dikonfirmasi. Pesanan Anda telah selesai.');
    }
}
