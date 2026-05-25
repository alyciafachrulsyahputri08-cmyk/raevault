@extends('layouts.admin')

@section('title', 'Ubah Alamat - L\'ARAVEL')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('addresses.index') }}" class="btn btn-light border shadow-sm mb-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Alamat
        </a>
        
        <div class="card card-modern border-0 shadow-sm">
            <div class="card-header bg-white border-bottom pt-4 px-4 px-md-5">
                <h4 class="page-title mb-1">Perbarui Alamat</h4>
                <p class="text-secondary small mt-1">Perbarui detail alamat pengiriman untuk pelanggan ini.</p>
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
                
                <form action="{{ route('addresses.update', $address->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-5">
                        <label for="customer_id" class="form-label">Nama Pelanggan</label>
                        <select class="form-select bg-light" id="customer_id" name="customer_id" required>
                            <option value="" disabled>-- Pilih Pelanggan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $address->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Detail Wilayah</h6>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="province_id" class="form-label">Provinsi</label>
                                <select class="form-select bg-light" id="province_id" name="province_id" required>
                                    <option value="" disabled>-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov['code'] }}" {{ old('province_id', $address->province_id) == $prov['code'] ? 'selected' : '' }}>
                                            {{ $prov['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="city_id" class="form-label">Kota / Kabupaten</label>
                                <select class="form-select bg-light" id="city_id" name="city_id" required>
                                    <option value="" disabled>-- Pilih Kota --</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city['code'] }}" {{ old('city_id', $address->city_id) == $city['code'] ? 'selected' : '' }}>
                                            {{ $city['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="district_id" class="form-label">Kecamatan</label>
                                <select class="form-select bg-light" id="district_id" name="district_id" required>
                                    <option value="" disabled>-- Pilih Kecamatan --</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district['code'] }}" {{ old('district_id', $address->district_id) == $district['code'] ? 'selected' : '' }}>
                                            {{ $district['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="village_id" class="form-label">Desa / Kelurahan</label>
                                <select class="form-select bg-light" id="village_id" name="village_id" required>
                                    <option value="" disabled>-- Pilih Desa --</option>
                                    @foreach($villages as $village)
                                        <option value="{{ $village['code'] }}" {{ old('village_id', $address->village_id) == $village['code'] ? 'selected' : '' }}>
                                            {{ $village['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <label for="detail" class="form-label">Detail Alamat Lengkap</label>
                        <textarea class="form-control bg-light" id="detail" name="detail" rows="3" required placeholder="Contoh: Nama Jalan, Gedung, No. Rumah / Patokan">{{ old('detail', $address->detail) }}</textarea>
                    </div>
                    
                    <hr class="my-4 border-secondary opacity-25">
                    
                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <button type="submit" class="btn btn-primary-custom shadow-sm"><i class="bi bi-check-lg me-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('province_id').addEventListener('change', function() {
        let provinceId = this.value;
        let citySelect = document.getElementById('city_id');
        let districtSelect = document.getElementById('district_id');
        let villageSelect = document.getElementById('village_id');

        citySelect.innerHTML = '<option value="" disabled selected>Memuat...</option>';
        citySelect.disabled = true;
        districtSelect.innerHTML = '<option value="" disabled selected>-- Pilih Kecamatan --</option>';
        districtSelect.disabled = true;
        villageSelect.innerHTML = '<option value="" disabled selected>-- Pilih Desa --</option>';
        villageSelect.disabled = true;

        fetch(`/api/cities?province_id=${provinceId}`)
            .then(res => res.json())
            .then(data => {
                citySelect.innerHTML = '<option value="" disabled selected>-- Pilih Kota --</option>';
                data.forEach(city => {
                    citySelect.innerHTML += `<option value="${city.code}">${city.name}</option>`;
                });
                citySelect.disabled = false;
            });
    });

    document.getElementById('city_id').addEventListener('change', function() {
        let cityId = this.value;
        let districtSelect = document.getElementById('district_id');
        let villageSelect = document.getElementById('village_id');

        districtSelect.innerHTML = '<option value="" disabled selected>Memuat...</option>';
        districtSelect.disabled = true;
        villageSelect.innerHTML = '<option value="" disabled selected>-- Pilih Desa --</option>';
        villageSelect.disabled = true;

        fetch(`/api/districts?city_id=${cityId}`)
            .then(res => res.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="" disabled selected>-- Pilih Kecamatan --</option>';
                data.forEach(district => {
                    districtSelect.innerHTML += `<option value="${district.code}">${district.name}</option>`;
                });
                districtSelect.disabled = false;
            });
    });

    document.getElementById('district_id').addEventListener('change', function() {
        let districtId = this.value;
        let villageSelect = document.getElementById('village_id');

        villageSelect.innerHTML = '<option value="" disabled selected>Memuat...</option>';
        villageSelect.disabled = true;

        fetch(`/api/villages?district_id=${districtId}`)
            .then(res => res.json())
            .then(data => {
                villageSelect.innerHTML = '<option value="" disabled selected>-- Pilih Desa --</option>';
                data.forEach(village => {
                    villageSelect.innerHTML += `<option value="${village.code}">${village.name}</option>`;
                });
                villageSelect.disabled = false;
            });
    });
</script>
@endsection
