@extends('backend.layouts')

@section('title', 'Kategori Ekstrakurikuler')

@section('content')

<!-- Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Kategori Ekstrakurikuler</h1>
            </div>

            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.extracurricular-categories.create') }}"
                   class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                {{ session('success') }}
            </div>
        @endif

        <div class="card card-outline card-primary">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title float-none mb-0">
                    Daftar Kategori
                </h3>
                <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
            </div>

            <div class="card-body p-0">

                <table class="table table-bordered table-striped mb-0">

                    <thead>
                        <tr>
                            <th width="5%" class="text-center"></th>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama Kategori</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="sortableCategories">

                        @forelse ($categories as $category)
                            <tr data-id="{{ $category->id }}">

                                <td class="text-center align-middle">
                                    <i class="fas fa-grip-vertical text-muted"
                                       title="Geser untuk mengubah urutan"></i>
                                </td>

                                <td class="text-center align-middle row-number">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="align-middle">
                                    <strong>{{ $category->name }}</strong>
                                </td>

                                <td class="align-middle">
                                    <a href="{{ route('admin.extracurricular-categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.extracurricular-categories.destroy', $category->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Hapus kategori ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada kategori
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
    #sortableCategories tr { cursor: grab; }
    #sortableCategories .btn { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableCategories');

if (tbody && tbody.querySelector('tr[data-id]')) {
    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form',
        preventOnFilter: false,
        onEnd: function () {
            const rows = [...tbody.querySelectorAll('tr[data-id]')];
            const ids = rows.map(tr => tr.dataset.id);

            rows.forEach((tr, i) => {
                tr.querySelector('.row-number').textContent = i + 1;
            });

            fetch('{{ route('admin.extracurricular-categories.update-order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ order: ids }),
            })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(d => showToast(d.message, 'success'))
            .catch(err => {
                console.error('Urutan gagal:', err);
                showToast('Gagal menyimpan urutan. Coba muat ulang halaman.', 'danger');
            });
        },
    });
}

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = 'alert alert-' + type + ' shadow-sm';
    toast.style.cssText = 'position:fixed;bottom:16px;right:16px;z-index:9999;padding:.5rem 1rem;';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}
</script>
@endpush