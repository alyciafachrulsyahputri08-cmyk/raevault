@extends('layouts.shop')

@section('content')
<div class="hero animate-fade-in">
    <div class="hero-content">
        <h1>Temukan Gaya<br>Terbaikmu.</h1>
        <p>Koleksi fashion premium dengan kualitas terbaik dan harga yang kompetitif. Belanja sekarang dan tampil lebih percaya diri.</p>
        <a href="#products" class="btn-premium shadow-lg">Belanja Sekarang <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</div>

<div id="products" class="mt-5">
    <!-- Search Bar above Produk Terbaru -->
    <div class="mb-4">
        <form action="{{ route('shop.search') }}" method="GET">
            <div class="position-relative">
                <i class="bi bi-search" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 1.05rem;"></i>
                <input type="text" name="q" class="form-control border-0 shadow-sm rounded-pill ps-5 py-3" placeholder="Cari fashion impianmu..." style="background: white; font-size: 1rem;">
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Produk Terbaru</h2>
            <p class="text-muted">Jangan lewatkan koleksi teranyar kami.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="text-primary fw-bold text-decoration-none">Lihat Semua <i class="bi bi-chevron-right"></i></a>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <a href="{{ route('shop.show', $product->id) }}" class="product-card animate-fade-in">
                <img src="{{ $product->image ? '/storage/'.$product->image : 'https://placehold.co/400x400?text=Fashion+Item' }}" class="product-image" alt="{{ $product->name }}">
                <div class="product-info">
                    <div class="product-category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
            </a>
        @empty
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-bag-x display-1 text-muted"></i>
                </div>
                <h4 class="text-muted">Belum ada produk tersedia.</h4>
                <p class="text-muted">Silakan kembali lagi nanti atau hubungi admin.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="mt-5 p-5 rounded-5 shadow-sm border" style="background: white;">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Kenapa Memilih Raevault?</h2>
            <div class="d-flex gap-3 mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                    <i class="bi bi-truck fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Pengiriman Cepat</h5>
                    <p class="text-muted mb-0">Kami menjamin pesananmu sampai tepat waktu.</p>
                </div>
            </div>
            <div class="d-flex gap-3 mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                    <i class="bi bi-shield-check fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Pembayaran Aman</h5>
                    <p class="text-muted mb-0">Integrasi Midtrans menjamin transaksi kamu aman.</p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                    <i class="bi bi-arrow-repeat fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Garansi Retur</h5>
                    <p class="text-muted mb-0">Barang tidak sesuai? Kembalikan dalam 7 hari.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 d-none d-md-block text-end">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded-5 shadow-lg" alt="Fashion Promo">
        </div>
    </div>
</div>
@endsection
