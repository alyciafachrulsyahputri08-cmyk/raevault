<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function index()
    {
        // Get orders assigned to this courier, sorted by oldest first (antrian)
        $orders = Order::where('courier_id', Auth::id())
            ->whereIn('status', ['paid', 'shipped', 'delivered', 'completed'])
            ->orderBy('created_at', 'asc') // Antrian: yang paling dulu dipesan, diantar duluan
            ->get();

        return view('courier.dashboard', compact('orders'));
    }

    public function showMap($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->courier_id != Auth::id()) {
            abort(403, 'Order is assigned to another courier.');
        }

        return view('courier.map', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:shipped,delivered'
        ]);

        $order->status = $request->status;
        $order->save();

        $statusMessages = [
            'shipped' => 'Paket berhasil diambil dari gudang. Silakan antar ke customer!',
            'delivered' => 'Paket telah sampai di tujuan. Menunggu konfirmasi customer.',
        ];

        return redirect()->back()->with('success', $statusMessages[$request->status] ?? 'Status diperbarui.');
    }

    public function updateLocation(Request $request, $id)
    {
        $order = Order::where('id', $id)->where('courier_id', Auth::id())->firstOrFail();
        
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Update courier location for ALL active orders assigned to this courier
        Order::where('courier_id', Auth::id())
            ->whereIn('status', ['paid', 'shipped'])
            ->update([
                'courier_latitude' => $request->latitude,
                'courier_longitude' => $request->longitude,
            ]);

        return response()->json(['success' => true]);
    }
}
