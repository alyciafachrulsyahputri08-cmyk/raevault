@extends('layouts.admin')

@section('title', 'Manajemen Transaksi - L\'ARAVEL')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Riwayat Transaksi</h3>
        <p class="text-secondary mb-0">Pantau status pesanan dan transaksi pelanggan Anda.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.pdf') }}" class="btn btn-danger-custom shadow-sm">
            <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
        </a>
        <a href="{{ route('admin.reports.excel') }}" class="btn btn-success-custom shadow-sm">
            <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
        </a>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-receipt-cutoff me-2"></i> Catat Transaksi Baru
        </a>
    </div>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="10%">Order ID</th>
                    <th>Pelanggan</th>
                    <th>Total Tagihan</th>
                    <th class="text-center">Status Pembayaran</th>
                    <th class="text-center" width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td class="text-center fw-bold text-dark">TRX-{{ $transaction->id }}</td>
                        <td class="fw-bold text-dark">{{ $transaction->user->name ?? 'Guest' }}</td>
                        <td class="fw-medium text-primary">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($transaction->status == 'paid' || $transaction->status == 'success')
                                <span class="badge bg-success">Berhasil</span>
                            @elseif($transaction->status == 'pending')
                                <span class="badge bg-warning text-dark">Tertunda</span>
                            @elseif($transaction->status == 'failed')
                                <span class="badge bg-danger">Gagal</span>
                            @else
                                <span class="badge bg-secondary">{{ $transaction->status ?? 'Menunggu' }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus catatan transaksi ini?');">
                                @csrf
                                @method('DELETE')
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-action-icon" title="Ubah">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="submit" class="btn btn-action-icon text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-secondary d-flex flex-column align-items-center">
                                <i class="bi bi-receipt fs-1 mb-3 opacity-50"></i>
                                <p class="mb-0 fw-bold text-dark fs-5">Belum Ada Transaksi</p>
                                <p class="text-secondary mt-1">Data riwayat pesanan kosong.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
