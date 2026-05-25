@extends('layouts.admin')

@section('title', 'Tambah Pelanggan - L\'ARAVEL')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <a href="{{ route('customers.index') }}" class="btn btn-light border shadow-sm mb-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Pelanggan
        </a>
        
        <div class="card card-modern border-0 shadow-sm">
            <div class="card-header bg-white border-bottom pt-4 px-4 px-md-5">
                <h4 class="page-title mb-1">Tambah Pelanggan Baru</h4>
                <p class="text-secondary small mt-1">Daftarkan pelanggan baru ke dalam sistem.</p>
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
                
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso">
                    </div>
                    
                    <div class="mb-5">
                        <label for="phone" class="form-label">Nomor WhatsApp Aktif</label>
                        <input type="text" class="form-control bg-light" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 08123456789">
                    </div>
                    
                    <hr class="my-4 border-secondary opacity-25">
                    
                    <div class="d-flex justify-content-end gap-3">
                        <button type="submit" class="btn btn-primary-custom w-100 shadow-sm"><i class="bi bi-person-check-fill me-2"></i> Simpan Pelanggan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
