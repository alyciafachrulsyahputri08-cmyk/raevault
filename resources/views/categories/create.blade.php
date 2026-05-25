@extends('layouts.admin')

@section('title', 'Tambah Kategori - L\'ARAVEL')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <a href="{{ route('categories.index') }}" class="btn btn-light border shadow-sm mb-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Kategori
        </a>
        
        <div class="card card-modern border-0 shadow-sm">
            <div class="card-header bg-white border-bottom pt-4 px-4 px-md-5">
                <h4 class="page-title mb-1">Tambah Kategori Baru</h4>
                <p class="text-secondary small mt-1">Tambahkan klasifikasi baru untuk produk Anda.</p>
            </div>
            <div class="card-body p-4 p-md-5 pt-md-4">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 d-flex align-items-center mb-4" style="background-color: #FEF2F2; color: #991B1B;">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-5">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control bg-light" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Elektronik, Pakaian...">
                    </div>
                    
                    <hr class="my-4 border-secondary opacity-25">
                    
                    <div class="d-flex justify-content-end gap-3">
                        <button type="submit" class="btn btn-primary-custom w-100 shadow-sm"><i class="bi bi-check-lg me-2"></i> Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
