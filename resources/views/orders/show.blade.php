@extends('layouts.shop')

@section('content')
<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Detail Pesanan #ORD-{{ $order->id }}</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary rounded-pill px-3"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Visual Stepper / Timeline Pelacakan Pesanan -->
            @if(!in_array($order->status, ['cancelled', 'returned', 'refunded']))
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-truck text-primary me-2"></i> Status Pengiriman</h5>
                <div class="position-relative mx-4 my-5" style="height: 10px;">
                    @php
                        $progressPercent = 0;
                        if (in_array($order->status, ['paid'])) $progressPercent = 33;
                        elseif (in_array($order->status, ['shipped'])) $progressPercent = 66;
                        elseif (in_array($order->status, ['delivered', 'completed'])) $progressPercent = 100;
                    @endphp
                    <div class="progress" style="height: 6px; margin-top: 17px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progressPercent }}%;" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <!-- Step 1: Menunggu Pembayaran -->
                    <div class="position-absolute top-50 start-0 translate-middle text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center border border-3 bg-white border-primary shadow-sm" style="width: 40px; height: 40px; margin: 0 auto;">
                            <i class="bi bi-wallet2 text-primary fw-bold fs-5"></i>
                        </div>
                        <span class="d-block small mt-2 fw-bold text-dark" style="font-size: 0.75rem; white-space: nowrap;">Menunggu Pembayaran</span>
                    </div>

                    <!-- Step 2: Packing -->
                    @php
                        $isPacking = in_array($order->status, ['paid', 'shipped', 'delivered', 'completed']);
                        $packingColor = $isPacking ? 'primary' : 'secondary';
                        $packingBorder = $isPacking ? 'primary' : '200';
                    @endphp
                    <div class="position-absolute top-50 translate-middle text-center" style="left: 33.333%;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center border border-3 bg-white border-{{ $packingBorder }} shadow-sm" style="width: 40px; height: 40px; margin: 0 auto;">
                            <i class="bi bi-box-seam text-{{ $packingColor }} fw-bold fs-5"></i>
                        </div>
                        <span class="d-block small mt-2 fw-bold text-{{ $isPacking ? 'dark' : 'muted' }}" style="font-size: 0.75rem; white-space: nowrap;">Sedang di-Packing</span>
                    </div>

                    <!-- Step 3: Kirim -->
                    @php
                        $isShipped = in_array($order->status, ['shipped', 'delivered', 'completed']);
                        $shippedColor = $isShipped ? 'primary' : 'secondary';
                        $shippedBorder = $isShipped ? 'primary' : '200';
                    @endphp
                    <div class="position-absolute top-50 translate-middle text-center" style="left: 66.666%;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center border border-3 bg-white border-{{ $shippedBorder }} shadow-sm" style="width: 40px; height: 40px; margin: 0 auto;">
                            <i class="bi bi-bicycle text-{{ $shippedColor }} fw-bold fs-5"></i>
                        </div>
                        <span class="d-block small mt-2 fw-bold text-{{ $isShipped ? 'dark' : 'muted' }}" style="font-size: 0.75rem; white-space: nowrap;">Dalam Perjalanan</span>
                    </div>

                    <!-- Step 4: Selesai -->
                    @php
                        $isCompleted = in_array($order->status, ['delivered', 'completed']);
                        $completedColor = $isCompleted ? 'primary' : 'secondary';
                        $completedBorder = $isCompleted ? 'primary' : '200';
                    @endphp
                    <div class="position-absolute top-50 start-100 translate-middle text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center border border-3 bg-white border-{{ $completedBorder }} shadow-sm" style="width: 40px; height: 40px; margin: 0 auto;">
                            <i class="bi bi-check2-all text-{{ $completedColor }} fw-bold fs-5"></i>
                        </div>
                        <span class="d-block small mt-2 fw-bold text-{{ $isCompleted ? 'dark' : 'muted' }}" style="font-size: 0.75rem; white-space: nowrap;">Selesai</span>
                    </div>
                </div>
                <div style="height: 35px;"></div>
            </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Item Pesanan</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <tbody>
                            @foreach($order->details as $detail)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $detail->variant->product->image ? asset('storage/'.$detail->variant->product->image) : 'https://placehold.co/60x60?text=P' }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            <div>
                                                <div class="fw-bold">{{ $detail->variant->product->name }}</div>
                                                <div class="text-muted small">{{ $detail->variant->size }} / {{ $detail->variant->color }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bagian Peta Lacak Kurir -->
        @if(in_array($order->status, ['shipped', 'completed']))
            <div class="col-lg-8 mt-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Lacak Lokasi Kurir</h5>
                    
                    @if($order->status == 'shipped')
                        @if($order->courier_latitude && $order->courier_longitude)
                            <div class="alert alert-info border-0 rounded-4 mb-3">
                                <i class="bi bi-bicycle me-2"></i> Pesanan sedang dalam perjalanan menuju lokasi Anda! Posisi kurir terpantau di peta.
                            </div>
                        @else
                            <div class="alert alert-warning border-0 rounded-4 mb-3">
                                <i class="bi bi-clock-history me-2"></i> Kurir sedang dalam perjalanan namun belum menyalakan pelacakan GPS.
                            </div>
                        @endif
                    @elseif($order->status == 'completed')
                        <div class="alert alert-success border-0 rounded-4 mb-3">
                            <i class="bi bi-check-circle me-2"></i> Pesanan telah sampai di tujuan.
                        </div>
                    @endif

                    <div id="customer-map" style="height: 400px; width: 100%; z-index: 1;" class="rounded-4 border shadow-sm"></div>
                </div>
            </div>
        @endif

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Informasi Pengiriman</h5>
                <p class="text-muted mb-1">Alamat:</p>
                <p class="fw-bold mb-4">{{ $order->address }}</p>

                <h5 class="fw-bold mb-4">Status Pembayaran</h5>
                <div class="mb-4">
                    @if($order->status == 'pending')
                        <div class="alert alert-warning border-0 rounded-4 mb-3">
                            Menunggu Pembayaran
                        </div>
                        @if($order->snap_token)
                            <button id="pay-button" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">Bayar Sekarang</button>
                        @endif
                    @elseif($order->status == 'returned')
                        <div class="alert alert-secondary border-0 rounded-4 mb-3">
                            <i class="bi bi-arrow-return-left me-2"></i> Pengajuan Pengembalian Sedang Diproses
                        </div>
                        <p class="small text-muted mb-0"><strong>Alasan:</strong> {{ $order->return_reason }}</p>
                    @elseif($order->status == 'refunded')
                        <div class="alert alert-danger border-0 rounded-4 mb-3">
                            <i class="bi bi-arrow-return-left me-2"></i> Pengembalian Disetujui (Refunded)
                        </div>
                        <p class="small text-muted mb-0"><strong>Alasan Pengembalian:</strong> {{ $order->return_reason }}</p>
                    @elseif($order->status == 'cancelled')
                        <div class="alert alert-danger border-0 rounded-4 mb-3">
                            <i class="bi bi-x-circle me-2"></i> Pesanan Dibatalkan
                        </div>
                    @else
                        @php $estimation = $order->getDeliveryEstimation(); @endphp
                        <div class="alert alert-success border-0 rounded-4 mb-3">
                            Lunas via {{ $order->payment_method }}
                        </div>
                        
                        <!-- Status Pengiriman / Konfirmasi Selesai -->
                        @if($order->status == 'paid')
                            <div class="alert alert-success border-0 rounded-4 mb-3">
                                <i class="bi bi-box-seam me-2"></i> Sedang di-Packing
                            </div>
                            <div class="bg-light rounded-4 p-3 border border-light mb-3">
                                <div class="small fw-bold text-dark mb-1">📅 Perkiraan Tiba / Dikirim:</div>
                                <div class="small text-primary fw-bold">{{ $estimation['date_label'] }}</div>
                                <div class="small text-muted mt-2" style="font-size: 0.75rem; line-height: 1.3;">
                                    <i class="bi bi-info-circle me-1"></i> {{ $estimation['description'] }}
                                </div>
                                <hr class="my-2">
                                <div class="small fw-bold text-dark mb-1">⏱️ Perkiraan Perjalanan Kurir:</div>
                                <div class="small text-info fw-bold">~{{ $estimation['travel_time'] }} (jarak: {{ $estimation['distance'] }})</div>
                            </div>
                        @elseif($order->status == 'shipped')
                            <div class="alert alert-info border-0 rounded-4 mb-3">
                                <i class="bi bi-bicycle me-2"></i> Dalam Perjalanan
                            </div>
                            <div class="bg-light rounded-4 p-3 border border-light mb-3">
                                <div class="small fw-bold text-dark mb-1">⏱️ Perkiraan Tiba di Rumah:</div>
                                <div class="small text-info fw-bold">~{{ $estimation['travel_time'] }} setelah dibawa kurir (jarak: {{ $estimation['distance'] }})</div>
                                <div class="small text-muted mt-2" style="font-size: 0.75rem; line-height: 1.3;">
                                    <i class="bi bi-geo-alt me-1"></i> Anda dapat memantau pergerakan kurir secara real-time pada peta di samping.
                                </div>
                            </div>
                        @elseif($order->status == 'delivered')
                            <div class="alert alert-primary border-0 rounded-4 mb-4">
                                <i class="bi bi-house-check me-2"></i> Pesanan Selesai - Paket Telah Sampai di Tujuan!
                            </div>
                            
                            <div class="d-flex flex-column gap-2 mt-3">
                                <form action="{{ route('orders.confirm', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-3 rounded-4 fw-bold shadow-sm">
                                        <i class="bi bi-check-circle me-2"></i> Konfirmasi Pesanan Selesai
                                    </button>
                                </form>
                                
                                <button type="button" class="btn btn-outline-danger w-100 py-3 rounded-4 fw-bold" data-bs-toggle="modal" data-bs-target="#returnModal">
                                    <i class="bi bi-arrow-return-left me-2"></i> Ajukan Pengembalian
                                </button>
                            </div>
                        @elseif($order->status == 'completed')
                            <div class="alert alert-primary border-0 rounded-4 mb-3">
                                <i class="bi bi-check2-all me-2"></i> Pesanan Selesai
                            </div>
                            
                            <div class="mt-4 border-top pt-4">
                                <h6 class="fw-bold mb-3"><i class="bi bi-box-seam text-danger me-2"></i> Produk Tidak Sesuai?</h6>
                                <button type="button" class="btn btn-outline-danger w-100 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#returnModal">
                                    Ajukan Pengembalian
                                </button>
                            </div>
                        @endif
                    @endif
                </div>

                @php
                    $subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
                @endphp
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal Produk</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted"><i class="bi bi-tag-fill text-success me-1"></i> Diskon (Pembelian di atas 300rb)</span>
                    <span class="fw-bold text-success">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted"><i class="bi bi-truck me-1"></i> Ongkir ({{ number_format($order->distance_km, 1) }} km)</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Pembayaran</span>
                    <span class="h4 fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pengajuan Pengembalian -->
@if(in_array($order->status, ['completed', 'delivered']))
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header bg-danger text-white border-0 py-3">
        <h5 class="modal-title fw-bold" id="returnModalLabel"><i class="bi bi-arrow-return-left me-2"></i> Ajukan Pengembalian</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('orders.return', $order->id) }}" method="POST">
          @csrf
          <div class="modal-body p-4">
            <p class="text-muted small mb-4">Silakan jelaskan alasan mengapa Anda ingin mengembalikan pesanan ini. Pengajuan Anda akan diulas oleh Admin kami.</p>
            <div class="mb-3">
                <label for="return_reason" class="form-label fw-bold">Alasan Pengembalian</label>
                <textarea class="form-control rounded-4" id="return_reason" name="return_reason" rows="4" placeholder="Misal: Barang cacat, ukuran tidak sesuai, dsb." required></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 pb-4 px-4">
            <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Kirim Pengajuan</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endif

@endsection

@section('scripts')
@if($order->status == 'pending' && $order->snap_token)
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $order->snap_token }}', {
            onSuccess: function(result){
                window.location.href = "{{ route('checkout.success', $order->id) }}";
            },
            onPending: function(result){
                alert("Menunggu pembayaran!");
            },
            onError: function(result){
                alert("Pembayaran gagal!");
            }
        });
    };
</script>
@endif

@if(in_array($order->status, ['shipped', 'completed']))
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
    var hasLocation = {{ ($order->courier_latitude && $order->courier_longitude) ? 'true' : 'false' }};
    var courierLat = {{ $order->courier_latitude ?? '-6.200000' }};
    var courierLng = {{ $order->courier_longitude ?? '106.816666' }};

    var destLat = {{ $order->destination_lat ?? 'null' }};
    var destLng = {{ $order->destination_lng ?? 'null' }};
    var hasDestination = destLat !== null && destLng !== null;

    var map = L.map('customer-map').setView([courierLat, courierLng], hasLocation ? 14 : 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    var courierIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/2830/2830305.png',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
    });

    var destIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/609/609803.png',
        iconSize: [35, 35],
        iconAnchor: [17, 35],
        popupAnchor: [0, -35]
    });

    var routingControl = null;
    var routeLineFallback = null;
    var routePopup = null;

    if (hasLocation && hasDestination) {
        // Create Routing Control between Courier and Customer Destination
        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(courierLat, courierLng),
                L.latLng(destLat, destLng)
            ],
            createMarker: function(i, wp, n) {
                if (i === 0) {
                    return L.marker(wp.latLng, {icon: courierIcon}).bindPopup('<b>Lokasi Kurir Saat Ini</b>');
                } else if (i === n - 1) {
                    return L.marker(wp.latLng, {icon: destIcon}).bindPopup('<b>Rumah Anda (Tujuan)</b>');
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
            
            if (routePopup) map.removeLayer(routePopup);
            routePopup = L.popup()
                .setLatLng([(courierLat + destLat) / 2, (courierLng + destLng) / 2])
                .setContent('<div class="text-center"><b>Jarak Kurir ke Rumah Anda: ' + dist.toFixed(1) + ' km</b><br>Estimasi Tiba: ~' + etaText + '</div>')
                .addTo(map);
        });

        routingControl.on('routingerror', function() {
            L.marker([courierLat, courierLng], {icon: courierIcon}).addTo(map).bindPopup('<b>Lokasi Kurir Saat Ini</b>');
            L.marker([destLat, destLng], {icon: destIcon}).addTo(map).bindPopup('<b>Rumah Anda (Tujuan)</b>').openPopup();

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
                .setContent('<b>Jarak ke Rumah: ' + dist.toFixed(1) + ' km (Garis Lurus)</b><br>ETA: ~' + etaText)
                .addTo(map);
        });
    } else if (hasLocation) {
        L.marker([courierLat, courierLng], {icon: courierIcon}).addTo(map)
            .bindPopup('<b>Lokasi Kurir Saat Ini</b>')
            .openPopup();
    } else {
        L.popup()
            .setLatLng([courierLat, courierLng])
            .setContent("<b>Menunggu Lokasi</b><br>Kurir belum mengirimkan lokasi GPS.")
            .openOn(map);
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
});
</script>
@endif
@endsection
