@extends('layouts.shop')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg rounded-5 overflow-hidden animate-fade-in">
            <div class="card-body p-5">
                <h3 class="fw-bold mb-4">Profil Saya</h3>
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4 text-center">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control rounded-pill" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill" value="{{ old('email', $user->email) }}" required readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Telepon/WhatsApp</label>
                        <input type="text" name="phone" class="form-control rounded-pill" value="{{ old('phone', $user->phone) }}" required placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Provinsi</label>
                            <select name="province_id" id="province_id" class="form-select rounded-pill" required>
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov['code'] }}" {{ old('province_id', $user->province_id) == $prov['code'] ? 'selected' : '' }}>{{ $prov['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kota/Kabupaten</label>
                            <select name="city_id" id="city_id" class="form-select rounded-pill" required {{ !$user->city_id ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kota --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kecamatan</label>
                            <select name="district_id" id="district_id" class="form-select rounded-pill" required {{ !$user->district_id ? 'disabled' : '' }}>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Desa/Kelurahan</label>
                            <select name="village_id" id="village_id" class="form-select rounded-pill" required {{ !$user->village_id ? 'disabled' : '' }}>
                                <option value="">-- Pilih Desa --</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Detail Alamat</label>
                        <textarea name="address_detail" class="form-control rounded-4" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW">{{ old('address_detail', $user->address_detail) }}</textarea>
                    </div>

                    <!-- Leaflet Map for Pin Location -->
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold"><i class="bi bi-pin-map me-1"></i> Pin Lokasi Koordinat (Opsional)</label>
                        <p class="text-muted small mb-2">Klik pada peta untuk menetapkan koordinat lokasi Anda.</p>
                        <div id="profile-map" style="height: 250px; width: 100%;" class="rounded-4 border shadow-sm mb-3"></div>
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude) }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude) }}">
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengubah password.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control rounded-pill">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-pill">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">Simpan Perubahan</button>
                    <a href="{{ url('/') }}" class="btn btn-light w-100 py-3 rounded-pill fw-bold border">Kembali ke Beranda</a>
                </form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const provinceSelect = document.getElementById('province_id');
        const citySelect = document.getElementById('city_id');
        const districtSelect = document.getElementById('district_id');
        const villageSelect = document.getElementById('village_id');

        // Initial load for existing data
        const oldProv = "{{ old('province_id', $user->province_id) }}";
        const oldCity = "{{ old('city_id', $user->city_id) }}";
        const oldDist = "{{ old('district_id', $user->district_id) }}";
        const oldVill = "{{ old('village_id', $user->village_id) }}";

        if (oldProv) {
            loadCities(oldProv, oldCity);
        }
        if (oldCity) {
            loadDistricts(oldCity, oldDist);
        }
        if (oldDist) {
            loadVillages(oldDist, oldVill);
        }

        provinceSelect.addEventListener('change', function() {
            loadCities(this.value);
            districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            districtSelect.disabled = true;
            villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            villageSelect.disabled = true;
        });

        citySelect.addEventListener('change', function() {
            loadDistricts(this.value);
            villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            villageSelect.disabled = true;
        });

        districtSelect.addEventListener('change', function() {
            loadVillages(this.value);
        });

        function loadCities(provinceId, selectedId = null) {
            if (!provinceId) return;
            citySelect.disabled = false;
            citySelect.innerHTML = '<option value="">Memuat...</option>';
            fetch(`/api/cities?province_id=${provinceId}`)
                .then(res => res.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
                    data.forEach(city => {
                        const selected = selectedId == city.code ? 'selected' : '';
                        citySelect.innerHTML += `<option value="${city.code}" ${selected}>${city.name}</option>`;
                    });
                });
        }

        function loadDistricts(cityId, selectedId = null) {
            if (!cityId) return;
            districtSelect.disabled = false;
            districtSelect.innerHTML = '<option value="">Memuat...</option>';
            fetch(`/api/districts?city_id=${cityId}`)
                .then(res => res.json())
                .then(data => {
                    districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                    data.forEach(district => {
                        const selected = selectedId == district.code ? 'selected' : '';
                        districtSelect.innerHTML += `<option value="${district.code}" ${selected}>${district.name}</option>`;
                    });
                });
        }

        function loadVillages(districtId, selectedId = null) {
            if (!districtId) return;
            villageSelect.disabled = false;
            villageSelect.innerHTML = '<option value="">Memuat...</option>';
            fetch(`/api/villages?district_id=${districtId}`)
                .then(res => res.json())
                .then(data => {
                    villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
                    data.forEach(village => {
                        const selected = selectedId == village.code ? 'selected' : '';
                        villageSelect.innerHTML += `<option value="${village.code}" ${selected}>${village.name}</option>`;
                    });
                });
        }

        // Map Setup
        var latInput = document.getElementById('latitude');
        var lngInput = document.getElementById('longitude');

        var initialLat = latInput.value ? parseFloat(latInput.value) : -6.3361;
        var initialLng = lngInput.value ? parseFloat(lngInput.value) : 106.7883;

        var profileMap = L.map('profile-map').setView([initialLat, initialLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(profileMap);

        var profileMarker = null;

        if (latInput.value && lngInput.value) {
            profileMarker = L.marker([initialLat, initialLng]).addTo(profileMap)
                .bindPopup('<b>Lokasi Tersimpan Anda</b>').openPopup();
        }

        profileMap.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            latInput.value = lat;
            lngInput.value = lng;

            if (profileMarker) profileMap.removeLayer(profileMarker);
            profileMarker = L.marker([lat, lng]).addTo(profileMap)
                .bindPopup('<b>Lokasi Baru Anda</b>').openPopup();
        });

        function geocodeProfileAddress() {
            var prov = provinceSelect.selectedIndex > 0 ? provinceSelect.options[provinceSelect.selectedIndex].text : '';
            var city = citySelect.selectedIndex > 0 ? citySelect.options[citySelect.selectedIndex].text : '';
            var dist = districtSelect.selectedIndex > 0 ? districtSelect.options[districtSelect.selectedIndex].text : '';
            var vill = villageSelect.selectedIndex > 0 ? villageSelect.options[villageSelect.selectedIndex].text : '';

            if (!prov) return;

            var query = [vill, dist, city, prov].filter(Boolean).join(', ');

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.length > 0) {
                        var lat = parseFloat(data[0].lat);
                        var lng = parseFloat(data[0].lon);
                        
                        latInput.value = lat;
                        lngInput.value = lng;

                        profileMap.setView([lat, lng], 13);
                        if (profileMarker) profileMap.removeLayer(profileMarker);
                        profileMarker = L.marker([lat, lng]).addTo(profileMap)
                            .bindPopup('<b>Lokasi Hasil Geocoding</b>').openPopup();
                    }
                })
                .catch(err => console.error("Geocoding failed:", err));
        }

        citySelect.addEventListener('change', geocodeProfileAddress);
        districtSelect.addEventListener('change', geocodeProfileAddress);
        villageSelect.addEventListener('change', geocodeProfileAddress);
    });
</script>
            </div>
        </div>
    </div>
</div>
@endsection
