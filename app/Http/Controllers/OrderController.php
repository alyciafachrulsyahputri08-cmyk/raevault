<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('details.variant.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function requestReturn(Request $request, $id)
    {
        $request->validate([
            'return_reason' => 'required|string|max:1000',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (!in_array($order->status, ['completed', 'delivered'])) {
            return back()->with('error', 'Hanya pesanan yang sudah diterima atau selesai yang dapat dikembalikan.');
        }

        $order->status = 'returned';
        $order->return_reason = $request->return_reason;
        $order->save();

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Admin akan segera memprosesnya.');
    }

    public function confirmReceived($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'delivered') {
            return back()->with('error', 'Pesanan belum diantar oleh kurir.');
        }

        $order->status = 'completed';
        $order->save();

        return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi diterima.');
    }
}
