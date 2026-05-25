@extends('layouts.shop')

@section('title', 'Koleksi - L\'ARAVEL')

@section('content')
<div class="mb-5 pb-4 border-bottom">
    <div class="d-flex align-items-center mb-2">
        <span class="text-primary fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Koleksi Terbaru</span>
    </div>
    <h2 class="page-title mb-3">Temukan Pilihan Terbaik</h2>
    <p class="text-secondary" style="max-width: 600px;">Jelajahi berbagai pilihan produk berkualitas tinggi yang telah kami kurasi khusus untuk memenuhi kebutuhan Anda.</p>
</div>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card card-modern card-modern-hover h-100 border-0 shadow-sm">
                <!-- Product Image -->
                <div class="position-relative bg-light" style="padding-top: 100%;">
                    @if($product->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" 
                             class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" 
                             alt="{{ $product->name }}">
                    @else
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary opacity-50">
                            <i class="bi bi-image fs-1 mb-2"></i>
                            <span style="font-size: 0.8rem;">No Image</span>
                        </div>
                    @endif
                    
                    @if($product->stock < 5 && $product->stock > 0)
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-danger rounded-pill px-2 py-1" style="font-size: 0.7rem;">Sisa {{ $product->stock }}</span>
                        </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="card-body d-flex flex-column p-4">
                    <div class="mb-1">
                        <span class="text-secondary" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ $product->category->name }}</span>
                    </div>
                    <h5 class="card-title fw-bold text-dark mb-2" style="font-size: 1.1rem; line-height: 1.4;">{{ $product->name }}</h5>
                    <div class="mt-auto pt-3 d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-primary" style="font-size: 1.15rem;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="card-footer bg-white border-top-0 p-4 pt-0">
                    <form action="{{ route('shop.add', $product->id) }}" method="POST">
                        @csrf
                        @if($product->stock > 0)
                            <button type="submit" class="btn btn-outline-custom w-100 d-flex align-items-center justify-content-center gap-2" style="padding: 0.6rem;">
                                <i class="bi bi-cart-plus"></i> Tambah
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary w-100 d-flex align-items-center justify-content-center gap-2 disabled" style="padding: 0.6rem; border-radius: 8px;">
                                <i class="bi bi-x-circle"></i> Habis
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 py-5">
            <div class="text-center text-secondary py-5">
                <i class="bi bi-box-seam fs-1 mb-3 d-block opacity-50"></i>
                <h4 class="fw-bold text-dark mb-2">Produk Belum Tersedia</h4>
                <p>Saat ini belum ada produk yang dapat ditampilkan. Silakan periksa kembali nanti.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
