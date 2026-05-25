@extends('layouts.shop')

@section('content')
<div class="animate-fade-in">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item text-muted">{{ $product->category->name ?? 'Category' }}</li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-5 overflow-hidden">
                <img src="{{ $product->image ? '/storage/'.$product->image : 'https://placehold.co/800x800?text=Product+Image' }}" class="img-fluid" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="ps-md-4">
                <h1 class="fw-bold mb-2">{{ $product->name }}</h1>
                <h2 class="text-primary fw-bold mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                
                <p class="text-muted mb-4">{{ $product->description }}</p>

                @if(!Auth::check() || !Auth::user()->isAdmin())
                    <form action="{{ route('shop.add', 'variant_placeholder') }}" method="POST" id="addToCartForm">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Varian (Size/Warna):</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($product->variants as $variant)
                                    <input type="radio" class="btn-check" name="variant_id" id="variant_{{ $variant->id }}" value="{{ $variant->id }}" {{ $loop->first ? 'checked' : '' }} data-stock="{{ $variant->stock }}">
                                    <label class="btn btn-outline-secondary rounded-pill px-4" for="variant_{{ $variant->id }}">
                                        {{ $variant->size }} - {{ $variant->color }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Jumlah:</label>
                            <div class="input-group" style="width: 140px;">
                                <button class="btn btn-light border" type="button" onclick="changeQty(-1)"><i class="bi bi-dash"></i></button>
                                <input type="number" name="qty" id="qty" value="1" min="1" class="form-control text-center">
                                <button class="btn btn-light border" type="button" onclick="changeQty(1)"><i class="bi bi-plus"></i></button>
                            </div>
                            <div class="mt-2 text-muted small" id="stockDisplay">Tersedia: {{ $product->variants->first()->stock ?? 0 }}</div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-4 fw-bold shadow-sm mb-3">
                            <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                        </button>
                        
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-danger flex-grow-1 py-2 rounded-4 fw-bold">
                                <i class="bi bi-heart me-1"></i> Wishlist
                            </button>
                            <button type="button" class="btn btn-outline-dark flex-grow-1 py-2 rounded-4 fw-bold">
                                <i class="bi bi-share me-1"></i> Share
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-info border-0 shadow-sm rounded-4 p-4 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-info-circle-fill text-primary fs-4 me-2"></i>
                            <h6 class="m-0 fw-bold">Mode Admin Aktif</h6>
                        </div>
                        <p class="small text-secondary mb-0">Sebagai Admin, Anda tidak dapat melakukan simulasi belanja atau transaksi. Silakan login sebagai pelanggan untuk mencoba fitur keranjang dan checkout.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const form = document.getElementById('addToCartForm');
    const variantInputs = document.querySelectorAll('input[name="variant_id"]');
    const stockDisplay = document.getElementById('stockDisplay');

    variantInputs.forEach(input => {
        input.addEventListener('change', function() {
            stockDisplay.textContent = 'Tersedia: ' + this.dataset.stock;
            // Update form action with selected variant ID
            const action = "{{ route('shop.add', ':id') }}";
            form.action = action.replace(':id', this.value);
        });
    });

    // Set initial action
    const initialVariant = document.querySelector('input[name="variant_id"]:checked');
    if (initialVariant) {
        const action = "{{ route('shop.add', ':id') }}";
        form.action = action.replace(':id', initialVariant.value);
    }

    function changeQty(delta) {
        const qtyInput = document.getElementById('qty');
        let val = parseInt(qtyInput.value) + delta;
        if (val < 1) val = 1;
        qtyInput.value = val;
    }
</script>
@endsection
