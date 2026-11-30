@extends('backend.layouts')

@section('title', 'Kelola Galeri')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">Kelola Galeri</h4>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Foto
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Daftar Foto</h3>
            <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="40"></th>
                            <th width="40" class="text-center">#</th>
                            <th width="80" class="text-center">Foto</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th width="100" class="text-center">Status</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="sortableGaleri">
                        @forelse($galeris as $galeri)
                            <tr data-id="{{ $galeri->id }}">
                                <td class="text-center align-middle">
                                    <i class="fas fa-grip-vertical text-muted drag-handle"
                                       title="Geser untuk mengubah urutan"></i>
                                </td>
                                <td class="text-center align-middle row-number">{{ $loop->iteration }}</td>
                                <td class="text-center align-middle">
                                    <img
                                        src="{{ asset('storage/' . $galeri->foto) }}"
                                        alt="{{ $galeri->judul }}"
                                        draggable="false"
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                                    />
                                </td>
                                <td class="align-middle">{{ $galeri->judul }}</td>
                                <td class="align-middle">{{ $galeri->deskripsi ?? '-' }}</td>
                                <td class="text-center align-middle">
                                    <div class="custom-control custom-switch d-inline-block">
                                        <input type="checkbox"
                                               class="custom-control-input toggle-active"
                                               id="toggle-{{ $galeri->id }}"
                                               data-url="{{ route('admin.galeri.toggle-active', $galeri) }}"
                                               {{ $galeri->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="toggle-{{ $galeri->id }}"></label>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada foto galeri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    #sortableGaleri tr { cursor: grab; }
    #sortableGaleri .custom-control,
    #sortableGaleri .custom-control * { cursor: pointer; }
    #sortableGaleri .btn { cursor: pointer; }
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
    const tbody = document.getElementById('sortableGaleri');

    // Kalau tabel kosong, nggak ada yang perlu di-init
    if (!tbody || !tbody.querySelector('tr[data-id]')) return;

    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form, .custom-control',
        preventOnFilter: false,
        onEnd: function () {
            const rows = [...tbody.querySelectorAll('tr[data-id]')];
            const ids  = rows.map(tr => tr.dataset.id);

            // update nomor urut di layar langsung
            rows.forEach((tr, i) => {
                tr.querySelector('.row-number').textContent = i + 1;
            });

            fetch('{{ route('admin.galeri.update-order') }}', {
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
                showToast(d.is_active ? 'Foto diaktifkan' : 'Foto dinonaktifkan', 'success');
            })
            .catch(() => {
                checkbox.checked = !checkbox.checked;   // balikin saklar kalau gagal
                showToast('Gagal mengubah status', 'danger');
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