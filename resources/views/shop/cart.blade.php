@extends('layouts.shop')

@section('content')
<div class="animate-fade-in">
    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0">Produk</th>
                                <th class="py-3 border-0">Harga</th>
                                <th class="py-3 border-0">Qty</th>
                                <th class="py-3 border-0">Total</th>
                                <th class="py-3 border-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cart->items as $item)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item->variant->product->image ? asset('storage/'.$item->variant->product->image) : 'https://placehold.co/80x80?text=P' }}" alt="Product" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            <div>
                                                <div class="fw-bold">{{ $item->variant->product->name }}</div>
                                                <div class="text-muted small">Varian: {{ $item->variant->size }} / {{ $item->variant->color }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->variant->product->price, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('shop.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->variant->stock }}" class="form-control form-control-sm text-center" style="width: 60px;">
                                            <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($item->variant->product->price * $item->qty, 0, ',', '.') }}</td>
                                    <td class="text-end px-4">
                                        <form action="{{ route('shop.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-cart-x display-1 text-muted"></i>
                                        <h5 class="text-muted mt-3">Keranjangmu masih kosong.</h5>
                                        <a href="/" class="btn btn-primary rounded-pill px-4 mt-3">Mulai Belanja</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($cart->items->count() > 0)
            @php
                $subtotal = $cart->items->sum(fn($i) => $i->variant->product->price * $i->qty);
                $discountAmount = 0;
                if ($subtotal > 300000) {
                    $discountAmount = floor($subtotal * 0.10); // 10% diskon
                }
                $total = $subtotal - $discountAmount;
            @endphp
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($discountAmount > 0)
                        <div class="d-flex justify-content-between mb-3 text-success">
                            <span><i class="bi bi-tag-fill me-1"></i> Diskon (Pembelian > 300rb)</span>
                            <span class="fw-bold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span class="text-info fw-bold small text-end">Dihitung saat checkout<br>(Rp 2.000 / km)</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 fw-bold">Total</span>
                        <span class="h5 fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">Checkout Sekarang</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
