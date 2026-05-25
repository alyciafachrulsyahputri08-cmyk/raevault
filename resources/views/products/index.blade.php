@extends('layouts.admin')

@section('title', 'Manajemen Produk - RAEVAULT')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in">
    <div>
        <h3 class="fw-bold mb-1">Daftar Produk</h3>
        <p class="text-muted mb-0">Kelola katalog produk premium Anda.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-lg me-2"></i> Tambah Produk
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4 py-3 border-0" width="5%">No</th>
                    <th class="py-3 border-0" width="10%">Visual</th>
                    <th class="py-3 border-0">Nama Produk</th>
                    <th class="py-3 border-0">Kategori</th>
                    <th class="py-3 border-0">Harga</th>
                    <th class="py-3 border-0 text-center">Stok (Total)</th>
                    <th class="py-3 border-0 text-end px-4" width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                    <tr>
                        <td class="px-4 text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center overflow-hidden" style="width: 50px; height: 50px;">
                                @if($product->image)
                                    @php
                                        $imagePath = str_replace('\\', '/', $product->image);
                                        $imagePath = ltrim($imagePath, '/');
                                    @endphp
                                    <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="text-muted" style="font-size: 10px;">No Img</div>
                                @endif
                            </div>
                        </td>
                        <td class="fw-bold">{{ $product->name }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td class="fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @php $totalStock = $product->variants->sum('stock'); @endphp
                            @if($totalStock > 0)
                                <span class="badge bg-success rounded-pill px-3">{{ $totalStock }} Unit</span>
                            @else
                                <span class="badge bg-danger rounded-pill px-3">Habis</span>
                            @endif
                        </td>
                        <td class="text-end px-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-light border rounded-pill px-3" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-light border text-danger rounded-pill px-3" title="Delete" onclick="if(confirm('Hapus produk ini?')) this.closest('form').submit();">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-box-seam display-1 text-muted opacity-25"></i>
                            <h5 class="text-muted mt-3">Belum ada produk.</h5>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
