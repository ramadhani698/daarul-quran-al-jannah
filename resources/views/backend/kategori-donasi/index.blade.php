@extends('backend.layouts')

@section('title', 'Kategori Donasi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Kategori Donasi</h5>
        <a href="{{ route('admin.kategori-donasi.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <p class="text-muted small mb-3">
            Geser baris untuk mengubah urutan tampil di halaman donasi publik.
        </p>

        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 40px;"></th>
                        <th style="width: 60px;" class="text-center">Icon</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Program</th>
                        <th style="width: 100px;" class="text-center">Status</th>
                        <th style="width: 110px;" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sortableKategori">
                    @forelse ($kategoris as $kategori)
                        <tr data-id="{{ $kategori->id }}">
                            <td class="text-center align-middle">
                                <i class="fas fa-grip-vertical text-muted drag-handle"
                                   title="Geser untuk mengubah urutan"></i>
                            </td>
                            <td class="text-center align-middle">
                                @if ($kategori->icon)
                                    <img src="{{ asset('storage/' . $kategori->icon) }}"
                                         alt="{{ $kategori->nama }}"
                                         draggable="false"
                                         style="width: 36px; height: 36px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="align-middle">{{ $kategori->nama }}</td>
                            <td class="align-middle">
                                <span class="badge badge-light border">{{ $kategori->programs_count }} program</span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="custom-control custom-switch d-inline-block">
                                    <input type="checkbox"
                                           class="custom-control-input toggle-active"
                                           id="toggle-{{ $kategori->id }}"
                                           data-url="{{ route('admin.kategori-donasi.toggle-active', $kategori) }}"
                                           {{ $kategori->is_active ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="toggle-{{ $kategori->id }}"></label>
                                </div>
                            </td>
                            <td class="text-right align-middle">
                                <a href="{{ route('admin.kategori-donasi.edit', $kategori) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                {{-- Teks konfirmasi lewat data-attribute, biar nama ber-apostrof nggak merusak JS --}}
                                <form action="{{ route('admin.kategori-donasi.destroy', $kategori) }}"
                                      method="POST" class="d-inline"
                                      data-confirm="Hapus kategori {{ $kategori->nama }}? Kategori yang masih punya program tidak bisa dihapus."
                                      onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada kategori donasi. Klik "Tambah Kategori" untuk membuat yang pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #sortableKategori tr { cursor: grab; }
    #sortableKategori .custom-control,
    #sortableKategori .custom-control * { cursor: pointer; }
    #sortableKategori .btn { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
{{-- SortableJS untuk drag & drop urutan --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
(function () {
    const tbody = document.getElementById('sortableKategori');

    // Kalau tabel kosong, nggak ada yang perlu di-init
    if (!tbody || !tbody.querySelector('tr[data-id]')) return;

    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form, .custom-control',
        preventOnFilter: false,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);

            fetch('{{ route('admin.kategori-donasi.update-order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ order: ids }),
            })
            .then(r => {
                if (!r.ok) throw new Error();
                return r.json();
            })
            .then(d => showToast(d.message, 'success'))
            .catch(() => showToast('Gagal menyimpan urutan. Coba muat ulang halaman.', 'danger'));
        },
    });

    // Saklar aktif/nonaktif
    document.querySelectorAll('.toggle-active').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            const checkbox = this;

            fetch(checkbox.dataset.url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(d => {
                if (!d.success) throw new Error();
                showToast(d.is_active ? 'Kategori diaktifkan' : 'Kategori dinonaktifkan', 'success');
            })
            .catch(() => {
                checkbox.checked = !checkbox.checked;   // balikin saklar kalau gagal
                showToast('Gagal mengubah status kategori', 'danger');
            });
        });
    });

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-' + type + ' shadow-sm';
        toast.style.cssText = 'position:fixed;bottom:16px;right:16px;z-index:9999;padding:.5rem 1rem;';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }
})();
</script>
@endpush