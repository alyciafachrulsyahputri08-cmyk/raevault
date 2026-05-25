@extends('layouts.admin')

@section('title', 'Manajemen Kategori - RAEVAULT')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in">
    <div>
        <h3 class="fw-bold mb-1">Daftar Kategori</h3>
        <p class="text-muted mb-0">Atur pengelompokan produk Anda.</p>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-2"></i> Tambah Kategori
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4 py-3 border-0" width="10%">No</th>
                    <th class="py-3 border-0">Nama Kategori</th>
                    <th class="py-3 border-0">Total Produk</th>
                    <th class="py-3 border-0 text-end px-4" width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                    <tr>
                        <td class="px-4 text-muted">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $category->name }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                {{ $category->products_count ?? $category->products()->count() }} Produk
                            </span>
                        </td>
                        <td class="text-end px-4">
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" onclick="editCategory({{ $category->id }}, '{{ $category->name }}')" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="submit" class="btn btn-sm btn-light border text-danger rounded-pill px-3" title="Delete" onclick="if(confirm('Hapus kategori ini? Semua produk di dalamnya akan terpengaruh.')) this.closest('form').submit(); return false;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-tags display-1 text-muted opacity-25"></i>
                            <h5 class="text-muted mt-3">Belum ada kategori.</h5>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold m-0">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: T-Shirt" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold m-0">Ubah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kategori</label>
                        <input type="text" name="name" id="edit_name" class="form-control rounded-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function editCategory(id, name) {
        document.getElementById('edit_name').value = name;
        document.getElementById('editForm').action = `/admin/categories/${id}`;
        new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
    }
</script>
@endsection
