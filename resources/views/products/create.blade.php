@extends('layouts.admin')

@section('title', 'Tambah Produk - RAEVAULT')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Tambah Produk Baru</h3>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Informasi Produk</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3 @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Harga (IDR)</label>
                            <input type="number" name="price" class="form-control rounded-3 @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" rows="5" class="form-control rounded-3">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Varian & Stok</h5>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" onclick="addVariant()">
                            <i class="bi bi-plus"></i> Tambah Varian Lain
                        </button>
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
                                @php $initialSizes = ['S', 'M', 'L', 'XL']; @endphp
                                @foreach($initialSizes as $index => $size)
                                    <tr class="variant-row">
                                        <td>
                                            <input type="text" name="variants[{{ $index }}][size]" class="form-control form-control-sm rounded-3" value="{{ $size }}" required>
                                        </td>
                                        <td>
                                            <input type="text" name="variants[{{ $index }}][color]" class="form-control form-control-sm rounded-3" placeholder="Warna" required>
                                        </td>
                                        <td>
                                            <input type="number" name="variants[{{ $index }}][stock]" class="form-control form-control-sm rounded-3" value="0" required>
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
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4">Gambar Produk</h5>
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control rounded-3" onchange="previewImage(this)">
                    </div>
                    <div id="image-preview" class="bg-light rounded-4 d-flex align-items-center justify-content-center overflow-hidden" style="height: 250px;">
                        <i class="bi bi-image display-1 text-muted opacity-25"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                    Simpan Produk
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    let variantCount = {{ count($initialSizes) }};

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
