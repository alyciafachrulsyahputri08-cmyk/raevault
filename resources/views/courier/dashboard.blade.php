@extends('layouts.shop')

@section('title', 'Dashboard Kurir - RAEVAULT')

@section('content')
<div class="animate-fade-in py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0"><i class="bi bi-truck text-primary me-2"></i> Dashboard Kurir</h2>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4">Daftar Pengiriman Anda</h5>
                <p class="text-muted small mb-4"><i class="bi bi-info-circle me-1"></i> Anda dapat mengambil dan mengantarkan beberapa pesanan sekaligus secara bersamaan.</p>
                
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Pesanan</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Jarak</th>
                                <th>Estimasi</th>
                                <th style="width: 30%;">Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $activeOrders = $orders->whereIn('status', ['paid', 'shipped']);
                                $queueNum = 0;
                            @endphp
                            @forelse($orders as $order)
                                @php
                                    $isActive = in_array($order->status, ['paid', 'shipped']);
                                    if ($isActive) $queueNum++;
                                    
                                    // Determine if this order can be actioned (always true now)
                                    $canAction = true;

                                    // Calculate ETA
                                    $etaText = '-';
                                    if ($order->distance_km) {
                                        $etaMinutes = ceil(($order->distance_km / 30) * 60);
                                        $etaText = $etaMinutes < 60 ? $etaMinutes . ' menit' : floor($etaMinutes/60) . 'j ' . ($etaMinutes%60) . 'm';
                                    }
                                @endphp
                                <tr class="{{ !$isActive ? 'table-light opacity-75' : ($isActive ? 'border-start border-primary border-3' : '') }}">
                                    <td>
                                        @if($isActive)
                                            <span class="badge bg-dark rounded-pill px-3 py-2 fs-6">#{{ $queueNum }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td><span class="fw-bold">#{{ $order->id }}</span></td>
                                    <td>
                                        @if($order->status == 'completed')
                                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                                        @elseif($order->status == 'delivered')
                                            <span class="badge bg-purple rounded-pill px-3 py-2" style="background: #7c3aed; color: white;"><i class="bi bi-house-check me-1"></i> Sampai Tujuan</span>
                                        @elseif($order->status == 'shipped')
                                            <span class="badge bg-info rounded-pill px-3 py-2"><i class="bi bi-bicycle me-1"></i> Dalam Perjalanan</span>
                                        @else
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="bi bi-box-seam me-1"></i> Menunggu Diambil</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->distance_km)
                                            <span class="fw-bold">{{ number_format($order->distance_km, 1) }} km</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><span class="text-info fw-bold">~{{ $etaText }}</span></td>
                                    <td class="small text-muted">{{ Str::limit($order->address, 60) }}</td>
                                    <td>
                                        <div class="d-flex flex-column gap-2">
                                            @if(in_array($order->status, ['paid', 'shipped']))
                                                <a href="{{ route('courier.order.map', $order->id) }}" class="btn btn-sm btn-outline-dark rounded-pill fw-bold">
                                                    <i class="bi bi-geo-alt"></i> Peta
                                                </a>
                                            @endif
                                            
                                            @if($order->status == 'paid')
                                                <form action="{{ route('courier.order.status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="shipped">
                                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold w-100">
                                                        <i class="bi bi-box-arrow-up"></i> Ambil
                                                    </button>
                                                </form>
                                            @elseif($order->status == 'shipped')
                                                <form action="{{ route('courier.order.status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="delivered">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill fw-bold w-100">
                                                        <i class="bi bi-house-check"></i> Sampai
                                                    </button>
                                                </form>
                                            @elseif($order->status == 'delivered')
                                                <span class="badge bg-secondary rounded-pill py-2 px-3">
                                                    <i class="bi bi-hourglass-split me-1"></i> Tunggu Konfirmasi
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        Tidak ada penugasan pesanan saat ini. Anda bisa bersantai!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List View -->
                <div class="d-block d-md-none">
                    @php
                        $queueNum = 0;
                    @endphp
                    @forelse($orders as $order)
                        @php
                            $isActive = in_array($order->status, ['paid', 'shipped']);
                            if ($isActive) $queueNum++;
                            
                            // Calculate ETA
                            $etaText = '-';
                            if ($order->distance_km) {
                                $etaMinutes = ceil(($order->distance_km / 30) * 60);
                                $etaText = $etaMinutes < 60 ? $etaMinutes . ' menit' : floor($etaMinutes/60) . 'j ' . ($etaMinutes%60) . 'm';
                            }
                        @endphp
                        <div class="card border-0 shadow-sm rounded-4 p-3 mb-3 {{ !$isActive ? 'bg-light opacity-75' : 'border-start border-primary border-3' }}" style="background: white;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="text-muted small">ID Pesanan</span>
                                    <h6 class="fw-bold m-0 text-dark">#{{ $order->id }}</h6>
                                </div>
                                <div>
                                    @if($isActive)
                                        <span class="badge bg-dark rounded-pill px-2 py-1">Antrean #{{ $queueNum }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <hr class="my-2 border-light">
                            
                            <div class="row g-2 mb-3 small">
                                <div class="col-6">
                                    <span class="text-muted d-block">Status:</span>
                                    @if($order->status == 'completed')
                                        <span class="badge bg-success rounded-pill px-2 py-1"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                                    @elseif($order->status == 'delivered')
                                        <span class="badge bg-purple rounded-pill px-2 py-1" style="background: #7c3aed; color: white;"><i class="bi bi-house-check me-1"></i> Sampai</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-info rounded-pill px-2 py-1"><i class="bi bi-bicycle me-1"></i> Jalan</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1"><i class="bi bi-box-seam me-1"></i> Siap Diambil</span>
                                    @endif
                                </div>
                                <div class="col-6 text-end">
                                    <span class="text-muted d-block">Total Tagihan:</span>
                                    <span class="fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>
                                <div class="col-6 mt-2">
                                    <span class="text-muted d-block">Jarak:</span>
                                    <span class="fw-bold">
                                        @if($order->distance_km)
                                            {{ number_format($order->distance_km, 1) }} km
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                                <div class="col-6 text-end mt-2">
                                    <span class="text-muted d-block">Estimasi Tiba:</span>
                                    <span class="text-info fw-bold">~{{ $etaText }}</span>
                                </div>
                                <div class="col-12 mt-2">
                                    <span class="text-muted d-block">Alamat Pengantaran:</span>
                                    <p class="mb-0 text-muted" style="line-height: 1.3;">{{ $order->address }}</p>
                                </div>
                            </div>
                            
                            <!-- Action Buttons inside card -->
                            <div class="d-flex gap-2">
                                @if(in_array($order->status, ['paid', 'shipped']))
                                    <a href="{{ route('courier.order.map', $order->id) }}" class="btn btn-outline-dark rounded-pill fw-bold w-100 py-2">
                                        <i class="bi bi-geo-alt"></i> Peta
                                    </a>
                                @endif
                                
                                @if($order->status == 'paid')
                                    <form action="{{ route('courier.order.status', $order->id) }}" method="POST" class="w-100">
                                        @csrf
                                        <input type="hidden" name="status" value="shipped">
                                        <button type="submit" class="btn btn-primary rounded-pill fw-bold w-100 py-2">
                                            <i class="bi bi-box-arrow-up"></i> Ambil
                                        </button>
                                    </form>
                                @elseif($order->status == 'shipped')
                                    <form action="{{ route('courier.order.status', $order->id) }}" method="POST" class="w-100">
                                        @csrf
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" class="btn btn-success rounded-pill fw-bold w-100 py-2">
                                            <i class="bi bi-house-check"></i> Sampai
                                        </button>
                                    </form>
                                @elseif($order->status == 'delivered')
                                    <div class="w-100 text-center py-2 bg-light rounded-pill small fw-semibold text-secondary">
                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Konfirmasi
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted bg-light rounded-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada penugasan pengiriman.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
