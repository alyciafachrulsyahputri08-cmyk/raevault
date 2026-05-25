@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-dark">{{ $stats['total_users'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-dark">{{ $stats['total_products'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box-seam fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-dark">{{ $stats['total_orders'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cart fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-dark">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-currency-dollar fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Area Chart -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Penjualan Bulanan ({{ date('Y') }})</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow animated--fade-in">
                            <div class="dropdown-header">Export:</div>
                            <a class="dropdown-item" href="{{ route('admin.reports.pdf') }}">Export PDF</a>
                            <a class="dropdown-item" href="{{ route('admin.reports.excel') }}">Export Excel</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Produk Terlaris</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="productsChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        @foreach($topProducts as $item)
                            <span class="mx-2">
                                <i class="bi bi-circle-fill" style="color: {{ ['#0f172a', '#059669', '#334155', '#475569', '#94a3b8'][$loop->index] }}"></i> {{ $item->variant->product->name }} ({{ $item->total_qty }})
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Assignment Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Penugasan Kurir untuk Pesanan Baru</h6>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Alamat Pengiriman</th>
                                    <th>Total</th>
                                    <th>Tugaskan Kurir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingOrders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->user->name ?? 'User terhapus' }}</td>
                                        <td>{{ Str::limit($order->address, 60) }}</td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('admin.assign_courier', $order->id) }}" method="POST" class="d-flex">
                                                @csrf
                                                <select name="courier_id" class="form-select form-select-sm me-2" required>
                                                    <option value="">-- Pilih Kurir --</option>
                                                    @foreach($couriers as $courier)
                                                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary">Tugaskan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada pesanan yang menunggu penugasan kurir.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Pengajuan Pengembalian Barang</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th style="width: 40%">Alasan Pengembalian</th>
                                    <th>Status Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($returnedOrders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->user->name ?? 'User terhapus' }}</td>
                                        <td class="text-muted"><em>"{{ $order->return_reason }}"</em></td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }} ({{ $order->payment_method }})</td>
                                        <td>
                                            <form action="{{ route('admin.process_return', $order->id) }}" method="POST" class="d-flex gap-2">
                                                @csrf
                                                <button type="submit" name="action" value="approve" class="btn btn-sm btn-success w-100" title="Setujui Pengembalian Dana">
                                                    <i class="bi bi-check-circle"></i> Setujui
                                                </button>
                                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger w-100" title="Tolak Pengajuan">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="bi bi-emoji-smile fs-3 text-muted d-block mb-2"></i>
                                            Tidak ada pengajuan pengembalian barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sales Chart
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: "Revenue",
                lineTension: 0.3,
                backgroundColor: "rgba(15, 23, 42, 0.05)",
                borderColor: "rgba(15, 23, 42, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(15, 23, 42, 1)",
                pointBorderColor: "rgba(15, 23, 42, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(15, 23, 42, 1)",
                pointHoverBorderColor: "rgba(15, 23, 42, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: [
                    @for($i=1; $i<=12; $i++)
                        {{ $monthlySales[$i] ?? 0 }},
                    @endfor
                ],
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
            scales: {
                x: { grid: { display: false, drawBorder: false } },
                y: { ticks: { maxTicksLimit: 5, padding: 10 } },
            }
        }
    });

    // Top Products Chart
    const ctx2 = document.getElementById('productsChart');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: [@foreach($topProducts as $item) "{{ $item->variant->product->name }}", @endforeach],
            datasets: [{
                data: [@foreach($topProducts as $item) {{ $item->total_qty }}, @endforeach],
                backgroundColor: ['#0f172a', '#059669', '#334155', '#475569', '#94a3b8'],
                hoverBackgroundColor: ['#1e293b', '#10b981', '#475569', '#64748b', '#cbd5e1'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            cutout: '80%',
        }
    });
</script>
@endsection
