@extends('layouts.admin')

@section('title', 'Ubah Transaksi - L\'ARAVEL')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('transactions.index') }}" class="btn btn-light border shadow-sm mb-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Riwayat Transaksi
        </a>
        
        <div class="card card-modern border-0 shadow-sm">
            <div class="card-header bg-white border-bottom pt-4 px-4 px-md-5">
                <h4 class="page-title mb-1">Pembaruan Transaksi #{{ $transaction->id }}</h4>
                <p class="text-secondary small mt-1">Perbarui detail informasi atau status pembayaran transaksi.</p>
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
                
                <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="customer_id" class="form-label">Pelanggan</label>
                            <select class="form-select bg-light" id="customer_id" name="customer_id" required>
                                <option value="" disabled>-- Pilih Pelanggan --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $transaction->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="address_id" class="form-label">Alamat Pengiriman</label>
                            <select class="form-select bg-light" id="address_id" name="address_id" required>
                                <option value="" disabled>-- Pilih Alamat --</option>
                                @foreach($addresses as $address)
                                    <option value="{{ $address->id }}" {{ old('address_id', $transaction->address_id) == $address->id ? 'selected' : '' }}>
                                        {{ $address->customer->name ?? '-' }} - {{ Str::limit($address->detail, 30) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="total_price" class="form-label">Total Tagihan (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary border-end-0">Rp</span>
                                <input type="number" class="form-control bg-light border-start-0 ps-0" id="total_price" name="total_price" value="{{ old('total_price', $transaction->total_price) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status Transaksi</label>
                            <select class="form-select bg-light" id="status" name="status" required>
                                <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Tertunda (Pending)</option>
                                <option value="success" {{ old('status', $transaction->status) == 'success' ? 'selected' : '' }}>Berhasil (Success)</option>
                                <option value="failed" {{ old('status', $transaction->status) == 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr class="my-4 border-secondary opacity-25">
                    
                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <button type="submit" class="btn btn-primary-custom w-100 shadow-sm"><i class="bi bi-check-lg me-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
