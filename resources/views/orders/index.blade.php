@extends('layouts.shop')

@section('content')
<div class="animate-fade-in">
    <h2 class="fw-bold mb-4">Riwayat Pesanan</h2>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0">ID Pesanan</th>
                        <th class="py-3 border-0">Tanggal</th>
                        <th class="py-3 border-0">Total</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="py-3 border-0"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 fw-bold">ORD-{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td class="fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 
                                    @if($order->status == 'pending') bg-warning text-dark 
                                    @elseif($order->status == 'paid') bg-success 
                                    @elseif($order->status == 'shipped') bg-info 
                                    @elseif(in_array($order->status, ['delivered', 'completed'])) bg-primary 
                                    @elseif($order->status == 'returned') bg-secondary 
                                    @elseif($order->status == 'refunded') bg-danger 
                                    @else bg-danger @endif">
                                    @if($order->status == 'pending') Menunggu Pembayaran
                                    @elseif($order->status == 'paid') Sedang di-Packing
                                    @elseif($order->status == 'shipped') Dalam Perjalanan
                                    @elseif(in_array($order->status, ['delivered', 'completed'])) Selesai
                                    @elseif($order->status == 'returned') Dikembalikan
                                    @elseif($order->status == 'refunded') Refund
                                    @else Dibatalkan @endif
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-receipt display-1 text-muted"></i>
                                <h5 class="text-muted mt-3">Belum ada pesanan.</h5>
                                <a href="/" class="btn btn-primary rounded-pill px-4 mt-3">Belanja Sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
