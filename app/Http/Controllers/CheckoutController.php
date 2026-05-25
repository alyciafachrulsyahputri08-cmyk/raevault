<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use App\Mail\OrderNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    // Lokasi Gudang/Toko (Cinere, Depok)
    const SHOP_LAT = -6.3361;
    const SHOP_LNG = 106.7883;

    // Tarif ongkir per km
    const SHIPPING_RATE_PER_KM = 2000;

    // Diskon: 10% jika subtotal >= 300.000
    const DISCOUNT_MIN_PURCHASE = 300000;
    const DISCOUNT_PERCENT = 10;

    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user->phone || !$user->province_id || !$user->address_detail) {
            return redirect()->route('profile.edit')->with('info', 'Silakan lengkapi nomor telepon dan alamat pengiriman Anda terlebih dahulu.');
        }

        $cart = Cart::with('items.variant.product')->where('user_id', Auth::id())->first();
        if (!$cart || $cart->items->count() == 0) {
            return redirect('/')->with('error', 'Keranjang kosong.');
        }

        $provinces = Http::withoutVerifying()->get('https://wilayah.id/api/provinces.json')->json()['data'] ?? [];

        $subtotal = $cart->items->sum(fn($i) => $i->variant->product->price * $i->qty);

        // Calculate discount
        $discountAmount = 0;
        if ($subtotal > self::DISCOUNT_MIN_PURCHASE) {
            $discountAmount = floor($subtotal * self::DISCOUNT_PERCENT / 100);
        }

        // Get admin coordinates for origin shipping address
        $admin = \App\Models\User::where('role', 'admin')->first();
        $shopLat = ($admin && $admin->latitude) ? (float) $admin->latitude : self::SHOP_LAT;
        $shopLng = ($admin && $admin->longitude) ? (float) $admin->longitude : self::SHOP_LNG;

        // Calculate delivery date estimation (5:00 PM / 17:00 cutoff)
        $now = \Carbon\Carbon::now()->locale('id');
        $hour = $now->hour;
        if ($hour < 17) {
            $shipDateText = 'Besok, ' . $now->copy()->addDay()->isoFormat('D MMMM YYYY');
            $shipDescText = 'Pemesanan masuk sebelum pukul 17:00 WIB. Barang di-packing hari ini & dikirim besok.';
        } else {
            $shipDateText = 'Lusa, ' . $now->copy()->addDays(2)->isoFormat('D MMMM YYYY');
            $shipDescText = 'Pemesanan masuk setelah pukul 17:00 WIB. Barang di-packing besok & dikirim lusa.';
        }
 
        return view('checkout.index', compact('cart', 'provinces', 'subtotal', 'discountAmount', 'shopLat', 'shopLng', 'shipDateText', 'shipDescText'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'destination_lat' => 'required|numeric',
            'destination_lng' => 'required|numeric',
        ]);

        $cart = Cart::with('items.variant.product')->where('user_id', Auth::id())->first();
        $subtotal = $cart->items->sum(fn($i) => $i->variant->product->price * $i->qty);

        // Get admin coordinates for origin shipping address
        $admin = \App\Models\User::where('role', 'admin')->first();
        $shopLat = ($admin && $admin->latitude) ? (float) $admin->latitude : self::SHOP_LAT;
        $shopLng = ($admin && $admin->longitude) ? (float) $admin->longitude : self::SHOP_LNG;

        // Calculate distance
        $destLat = $request->destination_lat;
        $destLng = $request->destination_lng;
        $distanceKm = Order::haversineDistance($shopLat, $shopLng, $destLat, $destLng);

        // Calculate shipping
        $shippingCost = (int) ceil($distanceKm * self::SHIPPING_RATE_PER_KM);

        // Calculate discount
        $discountAmount = 0;
        if ($subtotal > self::DISCOUNT_MIN_PURCHASE) {
            $discountAmount = floor($subtotal * self::DISCOUNT_PERCENT / 100);
        }

        $totalPrice = $subtotal + $shippingCost - $discountAmount;

        return DB::transaction(function () use ($cart, $totalPrice, $subtotal, $shippingCost, $discountAmount, $distanceKm, $destLat, $destLng, $request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'distance_km' => $distanceKm,
                'status' => 'pending',
                'address' => $request->address,
                'destination_lat' => $destLat,
                'destination_lng' => $destLng,
                'payment_method' => 'midtrans'
            ]);

            foreach ($cart->items as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $item->product_variant_id,
                    'qty' => $item->qty,
                    'price' => $item->variant->product->price
                ]);

                // Reduce stock
                $item->variant->decrement('stock', $item->qty);
            }

            // Midtrans Snap Token
            $user = Auth::user();
            $params = [
                'transaction_details' => [
                    'order_id' => 'ORD-' . $order->id . '-' . time(),
                    'gross_amount' => (int)$totalPrice,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => filter_var($user->email, FILTER_VALIDATE_EMAIL) ? $user->email : 'customer@example.com',
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            // Clear cart
            $cart->items()->delete();

            // Send Email Notification
            try {
                Mail::to($user->email)->send(new OrderNotification($order, 'checkout'));
            } catch (\Exception $e) {
                // Log the error but continue the process
                \Log::error("Failed to send order email: " . $e->getMessage());
            }

            return redirect()->route('checkout.success', $order->id);
        });
    }

    public function success($order_id)
    {
        $order = Order::findOrFail($order_id);
        return view('checkout.pay', [
            'transaction' => $order,
            'snapToken' => $order->snap_token
        ]);
    }

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.serverKey');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            // Extract order ID from ORD-{ID}-{TIME}
            $parts = explode('-', $request->order_id);
            $orderId = $parts[1] ?? null;

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order) {
                    if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                        $order->update(['status' => 'paid']);
                    } elseif ($request->transaction_status == 'pending') {
                        $order->update(['status' => 'pending']);
                    } elseif ($request->transaction_status == 'deny' || $request->transaction_status == 'expire' || $request->transaction_status == 'cancel') {
                        $order->update(['status' => 'failed']);
                    }
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function finished(Request $request)
    {
        $orderId = $request->get('order_id');
        // Midtrans returns order_id as ORD-ID-TIME
        $parts = explode('-', $orderId);
        $realId = $parts[1] ?? null;
        
        $order = Order::find($realId);

        // Sync status from Midtrans (sangat berguna untuk localhost karena callback tidak bisa masuk)
        if ($order && $order->status == 'pending' && $orderId) {
            try {
                $status = \Midtrans\Transaction::status($orderId);
                if ($status->transaction_status == 'capture' || $status->transaction_status == 'settlement') {
                    $order->update(['status' => 'paid']);
                } elseif ($status->transaction_status == 'deny' || $status->transaction_status == 'expire' || $status->transaction_status == 'cancel') {
                    $order->update(['status' => 'failed']);
                }
            } catch (\Exception $e) {
                \Log::error("Status Sync Error: " . $e->getMessage());
            }
        }
        
        return view('checkout.success', compact('order'));
    }
}
