@extends('layouts.admin')

@section('title', 'Ubah Produk - RAEVAULT')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Ubah Produk</h3>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Informasi Produk</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Harga (IDR)</label>
                            <input type="number" name="price" class="form-control rounded-3" value="{{ old('price', $product->price) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" rows="5" class="form-control rounded-3">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Varian & Stok</h5>
                    <div class="alert alert-info border-0 rounded-4 small">
                        <i class="bi bi-info-circle me-1"></i> Manajemen varian mendetail dapat dilakukan melalui fitur manajemen stok terpisah (Segera Hadir). Saat ini Anda dapat mengelola informasi dasar produk di sini.
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th width="30%">Ukuran</th>
                                    <th width="40%">Warna</th>
                                    <th width="20%">Stok</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody id="variants-container">
                                @foreach($product->variants as $index => $variant)
                                    <tr class="variant-row">
                                        <td>
                                            <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                            <input type="text" name="variants[{{ $index }}][size]" class="form-control form-control-sm rounded-3" value="{{ $variant->size }}" required>
                                        </td>
                                        <td>
                                            <input type="text" name="variants[{{ $index }}][color]" class="form-control form-control-sm rounded-3" value="{{ $variant->color }}" required>
                                        </td>
                                        <td>
                                            <input type="number" name="variants[{{ $index }}][stock]" class="form-control form-control-sm rounded-3" value="{{ $variant->stock }}" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-light text-danger" onclick="this.closest('.variant-row').remove()">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2" onclick="addVariant()">
                            <i class="bi bi-plus"></i> Tambah Varian Lain
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Gambar Produk</h5>
                    <div class="mb-3 text-center">
                        <div id="image-preview" class="bg-light rounded-4 d-flex align-items-center justify-content-center overflow-hidden mb-3" style="height: 250px;">
                            @if($product->image)
                                <img src="/storage/{{ $product->image }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <i class="bi bi-image display-1 text-muted opacity-25"></i>
                            @endif
                        </div>
                        <input type="file" name="image" class="form-control rounded-3" onchange="previewImage(this)">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                    Update Produk
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    let variantCount = {{ count($product->variants) }};

    function addVariant() {
        const container = document.getElementById('variants-container');
        const row = document.createElement('tr');
        row.className = 'variant-row animate-fade-in';
        row.innerHTML = `
            <td>
                <input type="text" name="variants[${variantCount}][size]" class="form-control form-control-sm rounded-3" placeholder="Ukuran" required>
            </td>
            <td>
                <input type="text" name="variants[${variantCount}][color]" class="form-control form-control-sm rounded-3" placeholder="Warna" required>
            </td>
            <td>
                <input type="number" name="variants[${variantCount}][stock]" class="form-control form-control-sm rounded-3" value="0" required>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-light text-danger" onclick="this.closest('.variant-row').remove()">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        container.appendChild(row);
        variantCount++;
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').innerHTML = `<img src="${e.target.result}" class="w-100 h-100 object-fit-cover">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
