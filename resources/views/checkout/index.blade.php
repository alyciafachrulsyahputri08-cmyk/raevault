@extends('layouts.shop')

@section('title', 'Checkout - RAEVAULT')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #checkout-map { z-index: 1; }
</style>
@endsection

@section('content')
<div class="animate-fade-in py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">Checkout</h2>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                    @csrf
                    <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt me-2"></i> Alamat Pengiriman</h5>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PROVINSI</label>
                            <select name="province_id" id="province_id" class="form-select rounded-pill" required>
                                <option value="">Pilih Provinsi</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov['code'] }}">{{ $prov['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">KOTA / KABUPATEN</label>
                            <select name="city_id" id="city_id" class="form-select rounded-pill" disabled required>
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">KECAMATAN</label>
                            <select name="district_id" id="district_id" class="form-select rounded-pill" disabled required>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DESA / KELURAHAN</label>
                            <select name="village_id" id="village_id" class="form-select rounded-pill" disabled required>
                                <option value="">Pilih Desa</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">ALAMAT LENGKAP (JALAN, NO RUMAH)</label>
                        <textarea name="address_detail" id="address_detail" rows="3" class="form-control rounded-4" placeholder="Contoh: Jl. Merdeka No. 123" required></textarea>
                    </div>

                    <!-- Pin Lokasi via Peta -->
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold"><i class="bi bi-pin-map me-1"></i> PIN LOKASI PENGIRIMAN</label>
                        <p class="text-muted small mb-2">Klik pada peta atau gunakan tombol "Gunakan Lokasi Saya" untuk menandai titik pengiriman Anda.</p>
                        <div class="d-flex gap-2 mb-2">
                            <button type="button" id="use-my-location" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                                <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi Saya
                            </button>
                            <span id="gps-status" class="text-muted small align-self-center"></span>
                        </div>
                        <div id="checkout-map" style="height: 300px; width: 100%;" class="rounded-4 border shadow-sm"></div>
                    </div>

                    <!-- Hidden fields -->
                    <input type="hidden" name="address" id="full_address">
                    <input type="hidden" name="destination_lat" id="destination_lat">
                    <input type="hidden" name="destination_lng" id="destination_lng">

                    <h5 class="fw-bold mb-4 mt-5"><i class="bi bi-bag-check me-2"></i> Ringkasan Pesanan</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->variant->product->image ? asset('storage/'.$item->variant->product->image) : 'https://placehold.co/50x50?text=P' }}" class="rounded-3" style="width: 40px; height: 40px; object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold small">{{ $item->variant->product->name }}</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $item->variant->size }} / {{ $item->variant->color }} x {{ $item->qty }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end fw-bold">Rp {{ number_format($item->variant->product->price * $item->qty, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-light rounded-4 p-4 mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold" id="subtotal-display">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if($discountAmount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="bi bi-tag-fill text-success me-1"></i> Diskon 10% (Pembelian di atas Rp 300.000)</span>
                            <span class="fw-bold text-success">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="bi bi-truck me-1"></i> Ongkir (<span id="distance-display">-</span> km x Rp 2.000)</span>
                            <span class="fw-bold" id="shipping-display">Menunggu lokasi...</span>
                        </div>

                        <div class="border-top border-bottom py-3 my-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><i class="bi bi-calendar-event me-1"></i> Perkiraan Tiba / Dikirim</span>
                                <span class="fw-bold text-primary text-end" id="ship-date-display">{{ $shipDateText }}</span>
                            </div>
                            <div class="text-muted text-end mb-3" style="font-size: 0.8rem; line-height: 1.3;">
                                <i class="bi bi-info-circle me-1"></i> {{ $shipDescText }}
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="bi bi-clock me-1"></i> Perkiraan Perjalanan Kurir</span>
                                <span class="fw-bold text-info" id="eta-display">Menunggu lokasi...</span>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted d-block small">TOTAL PEMBAYARAN</span>
                                <span class="h3 fw-bold text-primary m-0" id="total-display">-</span>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm" id="pay-btn" disabled>
                                Bayar Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    // Shop location (gudang)
    const SHOP_LAT = {{ $shopLat }};
    const SHOP_LNG = {{ $shopLng }};
    const RATE_PER_KM = 2000;
    const SUBTOTAL = {{ $subtotal }};
    const DISCOUNT = {{ $discountAmount }};

    // Address selectors
    const provSelect = document.getElementById('province_id');
    const citySelect = document.getElementById('city_id');
    const distSelect = document.getElementById('district_id');
    const villSelect = document.getElementById('village_id');

    // Map setup
    var map = L.map('checkout-map').setView([SHOP_LAT, SHOP_LNG], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Shop marker
    var shopIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/609/609803.png',
        iconSize: [30, 30], iconAnchor: [15, 30], popupAnchor: [0, -30]
    });
    L.marker([SHOP_LAT, SHOP_LNG], {icon: shopIcon}).addTo(map).bindPopup('<b>Gudang RAEVAULT</b>');

    // Destination marker
    var destMarker = null;
    var routeLine = null;

    function setDestination(lat, lng) {
        document.getElementById('destination_lat').value = lat;
        document.getElementById('destination_lng').value = lng;

        if (destMarker) map.removeLayer(destMarker);
        if (routeLine) map.removeLayer(routeLine);

        destMarker = L.marker([lat, lng]).addTo(map).bindPopup('<b>Lokasi Pengiriman</b>').openPopup();

        // Draw route line
        routeLine = L.polyline([[SHOP_LAT, SHOP_LNG], [lat, lng]], {
            color: '#0d6efd', weight: 4, dashArray: '10, 10', opacity: 0.8
        }).addTo(map);

        map.fitBounds(routeLine.getBounds(), { padding: [40, 40] });

        // Calculate distance
        var distKm = haversine(SHOP_LAT, SHOP_LNG, lat, lng);
        var shipping = Math.ceil(distKm * RATE_PER_KM);
        var total = SUBTOTAL + shipping - DISCOUNT;

        document.getElementById('distance-display').innerText = distKm.toFixed(1);
        document.getElementById('shipping-display').innerText = 'Rp ' + shipping.toLocaleString('id-ID');

        // Calculate ETA & shipping method based on distance
        var etaText = '';
        var shipDateLabel = '';
        
        var now = new Date();
        var cutoffHour = 17;
        var dispatchDate = new Date();
        if (now.getHours() < cutoffHour) {
            dispatchDate.setDate(now.getDate() + 1); // Besok
        } else {
            dispatchDate.setDate(now.getDate() + 2); // Lusa
        }
        
        var options = { day: 'numeric', month: 'long', year: 'numeric' };
        var dispatchDateStr = dispatchDate.toLocaleDateString('id-ID', options);

        if (distKm <= 30) {
            // Kurir Lokal Instan
            var etaMinutes = Math.ceil((distKm / 30) * 60);
            var durationText = etaMinutes < 60 ? etaMinutes + ' menit' : Math.floor(etaMinutes/60) + ' jam ' + (etaMinutes%60) + ' menit';
            
            etaText = '~' + durationText + ' setelah dibawa kurir';
            shipDateLabel = (now.getHours() < cutoffHour ? 'Besok, ' : 'Lusa, ') + dispatchDateStr;
        } else {
            // Ekspedisi / Kargo
            var minDays, maxDays, method;
            if (distKm <= 100) {
                minDays = 1; maxDays = 2; method = 'Ekspedisi Reguler (Antar Kota)';
            } else if (distKm <= 300) {
                minDays = 2; maxDays = 3; method = 'Ekspedisi Reguler (Antar Provinsi)';
            } else {
                minDays = 4; maxDays = 6; method = 'Ekspedisi Kargo (Luar Pulau)';
            }
            
            var minArrival = new Date(dispatchDate);
            minArrival.setDate(dispatchDate.getDate() + minDays);
            var maxArrival = new Date(dispatchDate);
            maxArrival.setDate(dispatchDate.getDate() + maxDays);
            
            var minArrivalStr = minArrival.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            var maxArrivalStr = maxArrival.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            
            shipDateLabel = minDays + ' - ' + maxDays + ' Hari (' + minArrivalStr + ' - ' + maxArrivalStr + ')';
            etaText = 'Diantar via ' + method;
        }
        
        document.getElementById('eta-display').innerText = etaText;
        document.getElementById('ship-date-display').innerText = shipDateLabel;

        document.getElementById('total-display').innerText = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('pay-btn').disabled = false;
    }

    function geocodeAddress() {
        var prov = provSelect.selectedIndex > 0 ? provSelect.options[provSelect.selectedIndex].text : '';
        var city = citySelect.selectedIndex > 0 ? citySelect.options[citySelect.selectedIndex].text : '';
        var dist = distSelect.selectedIndex > 0 ? distSelect.options[distSelect.selectedIndex].text : '';
        var vill = villSelect.selectedIndex > 0 ? villSelect.options[villSelect.selectedIndex].text : '';

        if (!prov) return;

        // Build query string for geocoding
        var query = [vill, dist, city, prov].filter(Boolean).join(', ');

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lng = parseFloat(data[0].lon);
                    setDestination(lat, lng);
                }
            })
            .catch(err => console.error("Geocoding failed:", err));
    }

    function haversine(lat1, lng1, lat2, lng2) {
        var R = 6371;
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLng/2) * Math.sin(dLng/2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    // Click on map to set destination
    map.on('click', function(e) {
        setDestination(e.latlng.lat, e.latlng.lng);
    });

    // Use my location button
    document.getElementById('use-my-location').addEventListener('click', function() {
        var status = document.getElementById('gps-status');
        if (!navigator.geolocation) {
            status.innerText = 'GPS tidak didukung browser Anda.';
            return;
        }
        status.innerText = 'Mendapatkan lokasi...';
        navigator.geolocation.getCurrentPosition(function(pos) {
            setDestination(pos.coords.latitude, pos.coords.longitude);
            status.innerText = 'Lokasi ditemukan!';
            setTimeout(() => status.innerText = '', 3000);
        }, function() {
            status.innerText = 'Gagal. Pastikan izin lokasi diaktifkan.';
        });
    });

    // Form submission: combine address text
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        var lat = document.getElementById('destination_lat').value;
        var lng = document.getElementById('destination_lng').value;
        if (!lat || !lng) {
            e.preventDefault();
            alert('Silakan pilih lokasi pengiriman pada peta terlebih dahulu!');
            return;
        }

        var prov = provSelect.options[provSelect.selectedIndex].text;
        var city = citySelect.options[citySelect.selectedIndex].text;
        var dist = distSelect.options[distSelect.selectedIndex].text;
        var vill = villSelect.options[villSelect.selectedIndex].text;
        var detail = document.getElementById('address_detail').value;
        document.getElementById('full_address').value = detail + ', ' + vill + ', ' + dist + ', ' + city + ', ' + prov;
    });

    // Auto-fill address from profile
    document.addEventListener('DOMContentLoaded', function() {
        const userProv = "{{ Auth::user()->province_id }}";
        const userCity = "{{ Auth::user()->city_id }}";
        const userDist = "{{ Auth::user()->district_id }}";
        const userVill = "{{ Auth::user()->village_id }}";
        const userDetail = `{!! Auth::user()->address_detail !!}`;

        if (userProv) { provSelect.value = userProv; loadCities(userProv, userCity); }
        if (userCity) { loadDistricts(userCity, userDist); }
        if (userDist) { loadVillages(userDist, userVill); }
        if (userDetail) { document.getElementById('address_detail').value = userDetail; }

        // If there's an address in profile, geocode it after dynamic selects load
        if (userProv && userCity && userDist && userVill) {
            setTimeout(geocodeAddress, 1500);
        } else {
            // Auto detect location on load
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(pos) {
                    setDestination(pos.coords.latitude, pos.coords.longitude);
                });
            }
        }
    });

    provSelect.addEventListener('change', function() { loadCities(this.value); });
    citySelect.addEventListener('change', function() { loadDistricts(this.value); geocodeAddress(); });
    distSelect.addEventListener('change', function() { loadVillages(this.value); geocodeAddress(); });
    villSelect.addEventListener('change', function() { geocodeAddress(); });

    function loadCities(provinceId, selectedId = null) {
        if (!provinceId) return;
        citySelect.disabled = true;
        citySelect.innerHTML = '<option value="">Memuat...</option>';
        fetch(`/api/cities?province_id=${provinceId}`)
            .then(res => res.json())
            .then(data => {
                citySelect.innerHTML = '<option value="">Pilih Kota</option>';
                data.forEach(item => {
                    const selected = selectedId == item.code ? 'selected' : '';
                    citySelect.innerHTML += `<option value="${item.code}" ${selected}>${item.name}</option>`;
                });
                citySelect.disabled = false;
            });
    }

    function loadDistricts(cityId, selectedId = null) {
        if (!cityId) return;
        distSelect.disabled = true;
        distSelect.innerHTML = '<option value="">Memuat...</option>';
        fetch(`/api/districts?city_id=${cityId}`)
            .then(res => res.json())
            .then(data => {
                distSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                data.forEach(item => {
                    const selected = selectedId == item.code ? 'selected' : '';
                    distSelect.innerHTML += `<option value="${item.code}" ${selected}>${item.name}</option>`;
                });
                distSelect.disabled = false;
            });
    }

    function loadVillages(districtId, selectedId = null) {
        if (!districtId) return;
        villSelect.disabled = true;
        villSelect.innerHTML = '<option value="">Memuat...</option>';
        fetch(`/api/villages?district_id=${districtId}`)
            .then(res => res.json())
            .then(data => {
                villSelect.innerHTML = '<option value="">Pilih Desa</option>';
                data.forEach(item => {
                    const selected = selectedId == item.code ? 'selected' : '';
                    villSelect.innerHTML += `<option value="${item.code}" ${selected}>${item.name}</option>`;
                });
                villSelect.disabled = false;
            });
    }
</script>
@endsection
