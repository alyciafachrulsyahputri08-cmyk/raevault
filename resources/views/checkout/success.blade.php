@extends('layouts.shop')

@section('title', 'Pembayaran Berhasil - L\'ARAVEL')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-8 col-lg-6">
        <div class="card card-modern border-0 shadow text-center p-4 p-md-5">
            <div class="mb-4">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                    <i class="bi bi-check-circle-fill fs-1"></i>
                </div>
            </div>
            
            <h3 class="fw-bold mb-3">Terima Kasih!</h3>
            <p class="text-secondary mb-4">Pesanan Anda telah kami terima dan sedang diproses. Silakan cek email atau halaman pesanan untuk melihat status terbaru.</p>
            
            @if($order)
            <div class="bg-light rounded-4 p-4 mb-4 text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Order ID</span>
                    <span class="fw-bold">#{{ $order->id }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Status Pembayaran</span>
                    <span class="badge bg-success">Berhasil</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Total</span>
                    <span class="fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
            @endif

            <div class="d-grid gap-2">
                <a href="{{ route('orders.index') }}" class="btn btn-primary-custom py-3 shadow-sm">
                    Lihat Pesanan Saya
                </a>
                <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary py-3 border-0">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
