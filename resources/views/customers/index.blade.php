@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan - L\'ARAVEL')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Daftar Pelanggan</h3>
        <p class="text-secondary mb-0">Kelola data pelanggan terdaftar.</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary-custom shadow-sm">
        <i class="bi bi-person-plus-fill me-2"></i> Tambah Pelanggan
    </a>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor Kontak</th>
                    <th class="text-center" width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $index => $customer)
                    <tr>
                        <td class="text-center text-secondary">{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $customer->name }}</td>
                        <td class="text-secondary">{{ $customer->phone }}</td>
                        <td class="text-center">
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus data pelanggan ini?');">
                                @csrf
                                @method('DELETE')
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-action-icon" title="Ubah">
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
                        <td colspan="4" class="text-center py-5">
                            <div class="text-secondary d-flex flex-column align-items-center">
                                <i class="bi bi-people fs-1 mb-3 opacity-50"></i>
                                <p class="mb-0 fw-bold text-dark fs-5">Belum Ada Pelanggan</p>
                                <p class="text-secondary mt-1">Data pelanggan kosong.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
