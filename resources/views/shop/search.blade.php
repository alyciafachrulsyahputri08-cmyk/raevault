@extends('layouts.shop')

@section('content')
<div class="animate-fade-in">
    <div class="mb-5">
        <h2 class="fw-bold">Hasil Pencarian: "{{ $q }}"</h2>
        <p class="text-muted">Ditemukan {{ $products->total() }} produk yang sesuai.</p>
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
                    <i class="bi bi-search display-1 text-muted"></i>
                </div>
                <h4 class="text-muted">Oops! Produk tidak ditemukan.</h4>
                <p class="text-muted">Coba gunakan kata kunci lain atau browse kategori kami.</p>
                <a href="/" class="btn btn-primary rounded-pill px-4 mt-3">Kembali ke Home</a>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $products->appends(['q' => $q])->links() }}
    </div>
</div>
@endsection
