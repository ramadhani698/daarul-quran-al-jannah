{{-- resources/views/backend/info-akademik/jadwal-harian/_table.blade.php --}}
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.info-akademik.jadwal-harian.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Jadwal
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-light border-0 py-3 d-flex justify-content-between align-items-center">
        <span class="font-weight-bold text-muted small text-uppercase">
            <i class="fas fa-clock mr-1"></i> Daftar Jadwal Harian
        </span>
        <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th width="40"></th>
                    <th width="120">Waktu</th>
                    <th>Kegiatan</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="jadwal-sortable">
                @forelse ($jadwals as $item)
                <tr data-id="{{ $item->id }}">
                    <td class="text-center align-middle">
                        <i class="fas fa-grip-vertical text-muted drag-handle"
                           title="Geser untuk mengubah urutan"></i>
                    </td>
                    <td class="align-middle">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                    <td class="align-middle">{{ $item->kegiatan }}</td>
                    <td class="text-center align-middle">
                        <a href="{{ route('admin.info-akademik.jadwal-harian.edit', $item) }}"
                           class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.info-akademik.jadwal-harian.destroy', $item) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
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
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-2x mb-2 d-block" style="opacity:.25;"></i>
                        Belum ada jadwal harian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<style>
    #jadwal-sortable tr { cursor: grab; }
    #jadwal-sortable .btn { cursor: pointer; }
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
    const tbody = document.getElementById('jadwal-sortable');

    // Kalau tabel kosong, nggak ada yang perlu di-init
    if (!tbody || !tbody.querySelector('tr[data-id]')) return;

    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form',
        preventOnFilter: false,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);

            fetch('{{ route('admin.info-akademik.jadwal-harian.update-order') }}', {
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