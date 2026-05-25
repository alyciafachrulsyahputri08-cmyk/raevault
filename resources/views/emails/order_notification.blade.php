<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Outfit', sans-serif; color: #1e293b; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { text-align: center; margin-top: 30px; color: #64748b; font-size: 12px; }
        .btn { background: #6366f1; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="color: #6366f1;">RAEVAULT</h1>
        </div>

        @if($type === 'checkout')
            <h2>Terima Kasih atas Pesananmu!</h2>
            <p>Halo {{ $order->user->name }}, pesananmu dengan nomor <strong>ORD-{{ $order->id }}</strong> telah kami terima dan sedang menunggu pembayaran.</p>
        @else
            <h2>Pembayaran Berhasil!</h2>
            <p>Halo {{ $order->user->name }}, pembayaran untuk pesanan <strong>ORD-{{ $order->id }}</strong> telah berhasil kami terima. Kami akan segera memproses pengiriman barangmu.</p>
        @endif

        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; margin: 20px 0;">
            <h3 style="margin-top: 0;">Detail Pesanan:</h3>
            <p>Total: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
            <p>Alamat: {{ $order->address }}</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ route('orders.show', $order->id) }}" class="btn">Lihat Pesanan Saya</a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} RAE'STORE. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
