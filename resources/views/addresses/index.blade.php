@extends('layouts.admin')

@section('title', 'Manajemen Alamat - L\'ARAVEL')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Daftar Alamat</h3>
        <p class="text-secondary mb-0">Kelola data alamat pengiriman pelanggan.</p>
    </div>
    <a href="{{ route('addresses.create') }}" class="btn btn-primary-custom shadow-sm">
        <i class="bi bi-pin-map-fill me-2"></i> Tambah Alamat
    </a>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Pelanggan</th>
                    <th>Provinsi / Kota / Kec / Desa</th>
                    <th>Detail Alamat Lengkap</th>
                    <th class="text-center" width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($addresses as $index => $address)
                    <tr>
                        <td class="text-center text-secondary">{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $address->customer->name ?? '-' }}</td>
                        <td>
                            <span class="text-secondary" style="font-size: 0.85rem;">
                                {{ $address->village_name ?? $address->village_id }}, {{ $address->district_name ?? $address->district_id }}, {{ $address->city_name ?? $address->city_id }}, {{ $address->province_name ?? $address->province_id }}
                            </span>
                        </td>
                        <td>
                            <span class="text-truncate d-inline-block text-secondary" style="max-width: 250px;" title="{{ $address->detail }}">{{ $address->detail }}</span>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus data alamat ini?');">
                                @csrf
                                @method('DELETE')
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('addresses.edit', $address->id) }}" class="btn btn-action-icon" title="Ubah">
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
                                <i class="bi bi-map fs-1 mb-3 opacity-50"></i>
                                <p class="mb-0 fw-bold text-dark fs-5">Data Alamat Kosong</p>
                                <p class="text-secondary mt-1">Belum ada data alamat pelanggan terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
