@extends('layouts.shop')

@section('title', 'Peta Pengiriman - RAEVAULT')

@section('content')
<div class="animate-fade-in py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Peta Pengiriman</h2>
                <a href="{{ route('courier.dashboard') }}" class="btn btn-outline-dark rounded-pill fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-light border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-dark">Pesanan #{{ $order->id }}</h5>
                    @if($order->distance_km)
                        <span class="badge bg-primary rounded-pill px-3 py-2">
                            <i class="bi bi-signpost-2 me-1"></i> {{ number_format($order->distance_km, 1) }} km dari gudang
                        </span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start mb-4 bg-light p-3 rounded-4">
                        <i class="bi bi-house-door-fill text-primary fs-3 me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Tujuan:</h6>
                            <p class="text-muted m-0">{{ $order->address }}</p>
                        </div>
                    </div>
                    
                    <div id="map" style="height: 450px; width: 100%; z-index: 1;" class="rounded-4 border shadow-sm"></div>
                    
                    <div class="mt-4 text-center">
                        <button id="update-location-btn" class="btn btn-primary btn-lg rounded-pill fw-bold px-5 shadow-sm">
                            <i class="bi bi-crosshair me-2"></i> Update Lokasi Saya Saat Ini
                        </button>
                        <div id="location-status" class="mt-2 text-muted fw-bold small"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<!-- Leaflet Routing Machine CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<style>
    /* Hapus panel instruksi rute di atas peta agar tampilan lebih clean */
    .leaflet-routing-container {
        display: none !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Courier's last known position
    var courierLat = {{ $order->courier_latitude ?? '-6.200000' }};
    var courierLng = {{ $order->courier_longitude ?? '106.816666' }};
    var hasCourierPos = {{ ($order->courier_latitude && $order->courier_longitude) ? 'true' : 'false' }};

    // Customer destination
    var destLat = {{ $order->destination_lat ?? 'null' }};
    var destLng = {{ $order->destination_lng ?? 'null' }};
    var hasDestination = destLat !== null && destLng !== null;

    var map = L.map('map').setView([courierLat, courierLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Courier marker (blue)
    var courierIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/2830/2830305.png',
        iconSize: [40, 40], iconAnchor: [20, 40], popupAnchor: [0, -40]
    });
    var courierMarker = null;

    // Destination marker (red house)
    var destIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/609/609803.png',
        iconSize: [35, 35], iconAnchor: [17, 35], popupAnchor: [0, -35]
    });

    var routingControl = null;
    var routeLineFallback = null;
    var routePopup = null;

    if (hasDestination) {
        // Create Routing Control
        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(courierLat, courierLng),
                L.latLng(destLat, destLng)
            ],
            createMarker: function(i, wp, n) {
                if (i === 0) {
                    courierMarker = L.marker(wp.latLng, {icon: courierIcon}).bindPopup('<b>Posisi Anda (Kurir)</b>');
                    return courierMarker;
                } else if (i === n - 1) {
                    return L.marker(wp.latLng, {icon: destIcon}).bindPopup('<b>Rumah Customer</b>');
                }
                return null;
            },
            lineOptions: {
                styles: [{color: '#0d6efd', opacity: 0.8, weight: 6}]
            },
            show: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true
        }).addTo(map);

        routingControl.on('routesfound', function(e) {
            var routes = e.routes;
            var summary = routes[0].summary;
            var dist = summary.totalDistance / 1000; // km
            var time = Math.round(summary.totalTime / 60); // minutes
            var etaText = time < 60 ? time + ' menit' : Math.floor(time/60) + ' jam ' + (time%60) + ' menit';
            
            // Remove old popup if exists
            if (routePopup) map.removeLayer(routePopup);

            routePopup = L.popup()
                .setLatLng([(courierLat + destLat) / 2, (courierLng + destLng) / 2])
                .setContent('<div class="text-center"><b>Jarak Rute: ' + dist.toFixed(1) + ' km</b><br>Estimasi Waktu: ~' + etaText + '</div>')
                .addTo(map);
        });

        // Fallback in case routing fails
        routingControl.on('routingerror', function() {
            console.warn("OSRM Routing failed. Falling back to straight line.");
            if (!courierMarker) {
                courierMarker = L.marker([courierLat, courierLng], {icon: courierIcon}).addTo(map)
                    .bindPopup('<b>Posisi Anda (Kurir)</b>');
            }
            L.marker([destLat, destLng], {icon: destIcon}).addTo(map)
                .bindPopup('<b>Rumah Customer</b>').openPopup();

            if (routeLineFallback) map.removeLayer(routeLineFallback);
            routeLineFallback = L.polyline([[courierLat, courierLng], [destLat, destLng]], {
                color: '#0d6efd', weight: 4, dashArray: '10, 10', opacity: 0.8
            }).addTo(map);

            var bounds = L.latLngBounds([[courierLat, courierLng], [destLat, destLng]]);
            map.fitBounds(bounds, { padding: [50, 50] });

            var dist = haversine(courierLat, courierLng, destLat, destLng);
            var etaMin = Math.ceil((dist / 30) * 60);
            var etaText = etaMin < 60 ? etaMin + ' menit' : Math.floor(etaMin/60) + ' jam ' + (etaMin%60) + ' menit';
            
            if (routePopup) map.removeLayer(routePopup);
            routePopup = L.popup()
                .setLatLng([(courierLat + destLat) / 2, (courierLng + destLng) / 2])
                .setContent('<b>' + dist.toFixed(1) + ' km (Garis Lurus)</b><br>ETA: ~' + etaText)
                .addTo(map);
        });
    } else {
        // Just show courier
        courierMarker = L.marker([courierLat, courierLng], {icon: courierIcon}).addTo(map)
            .bindPopup('<b>Posisi Anda (Kurir)</b>').openPopup();
    }

    function haversine(lat1, lng1, lat2, lng2) {
        var R = 6371;
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) *
                Math.sin(dLng/2) * Math.sin(dLng/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    // Update Location button
    var updateBtn = document.getElementById('update-location-btn');
    var statusText = document.getElementById('location-status');

    updateBtn.addEventListener('click', function() {
        if (!navigator.geolocation) {
            statusText.innerText = "Geolocation tidak didukung oleh browser Anda.";
            return;
        }

        statusText.innerText = "Mendapatkan lokasi...";
        updateBtn.disabled = true;

        navigator.geolocation.getCurrentPosition(function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;

            // Update courier marker
            if (courierMarker) {
                courierMarker.setLatLng([lat, lng]);
            }

            // Update route line
            if (hasDestination) {
                if (routingControl) {
                    routingControl.setWaypoints([
                        L.latLng(lat, lng),
                        L.latLng(destLat, destLng)
                    ]);
                } else {
                    if (routeLineFallback) map.removeLayer(routeLineFallback);
                    routeLineFallback = L.polyline([[lat, lng], [destLat, destLng]], {
                        color: '#0d6efd', weight: 4, dashArray: '10, 10', opacity: 0.8
                    }).addTo(map);

                    var bounds = L.latLngBounds([[lat, lng], [destLat, destLng]]);
                    map.fitBounds(bounds, { padding: [50, 50] });
                }
            } else {
                map.setView([lat, lng], 15);
            }

            // Send to server
            fetch('{{ route("courier.order.location", $order->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ latitude: lat, longitude: lng })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    statusText.innerText = "Lokasi berhasil diupdate!";
                    setTimeout(() => statusText.innerText = "", 3000);
                } else {
                    statusText.innerText = "Gagal mengupdate lokasi.";
                }
            })
            .catch(error => {
                statusText.innerText = "Terjadi kesalahan koneksi.";
                console.error(error);
            })
            .finally(() => {
                updateBtn.disabled = false;
            });

        }, function(error) {
            statusText.innerText = "Gagal mendapatkan lokasi. Pastikan izin lokasi diberikan.";
            updateBtn.disabled = false;
        });
    });
});
</script>
@endsection
