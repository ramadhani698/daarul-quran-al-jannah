@extends('backend.layouts')

@section('title', 'Kelola Alumni')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 mb-0 font-weight-bold">Kelola Alumni</h1>
        <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Alumni
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Filter Tipe --}}
    <div class="card mb-4">
        <div class="card-body">
            <a href="{{ route('admin.alumni.index') }}"
               class="btn btn-sm mr-2 {{ !request('tipe') ? 'btn-primary' : 'btn-outline-primary' }}">
                Semua
            </a>
            <a href="{{ route('admin.alumni.index', ['tipe' => 'sebaran']) }}"
               class="btn btn-sm mr-2 {{ request('tipe') === 'sebaran' ? 'btn-success' : 'btn-outline-success' }}">
                Sebaran Alumni
            </a>
            <a href="{{ route('admin.alumni.index', ['tipe' => 'kiprah']) }}"
               class="btn btn-sm {{ request('tipe') === 'kiprah' ? 'btn-info' : 'btn-outline-info' }}">
                Kiprah Alumni
            </a>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Daftar Alumni</h3>
            @if ($isSortable)
                <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
            @else
                <small class="text-muted">Pilih <strong>Sebaran Alumni</strong> atau <strong>Kiprah Alumni</strong> untuk mengatur urutan</small>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            @if ($isSortable)
                                <th style="width:40px"></th>
                            @endif
                            <th class="pl-3" style="width:50px">#</th>
                            <th style="width:70px">Foto</th>
                            <th>Nama</th>
                            <th style="width:100px">Tipe</th>
                            <th>Profesi / Kampus</th>
                            <th style="width:80px">Lulus</th>
                            <th style="width:80px" class="text-center">Juz</th>
                            <th style="width:90px" class="text-center">Status</th>
                            <th style="width:110px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="sortableAlumni" data-sortable="{{ $isSortable ? '1' : '0' }}">
                        @forelse($alumnis as $alumni)
                            <tr data-id="{{ $alumni->id }}">

                                @if ($isSortable)
                                    <td class="text-center align-middle">
                                        <i class="fas fa-grip-vertical text-muted"
                                           title="Geser untuk mengubah urutan"></i>
                                    </td>
                                @endif

                                <td class="pl-3 align-middle text-muted small row-number">
                                    {{ $isSortable ? $loop->iteration : $alumnis->firstItem() + $loop->index }}
                                </td>

                                <td class="align-middle">
                                    <img src="{{ $alumni->foto_url }}"
                                         alt="{{ $alumni->nama }}"
                                         class="rounded-circle"
                                         draggable="false"
                                         style="width:40px;height:40px;object-fit:cover;">
                                </td>

                                <td class="align-middle">
                                    <div class="font-weight-bold small">{{ $alumni->nama }}</div>
                                    @if($alumni->badge)
                                        <span class="badge badge-warning" style="font-size:10px;">
                                            {{ $alumni->badge }}
                                        </span>
                                    @endif
                                </td>

                                <td class="align-middle">
                                    @if($alumni->tipe === 'sebaran')
                                        <span class="badge badge-success">Sebaran</span>
                                    @else
                                        <span class="badge badge-info">Kiprah</span>
                                    @endif
                                </td>

                                <td class="align-middle small">{{ $alumni->profesi_atau_kampus }}</td>

                                <td class="align-middle small text-muted">{{ $alumni->tahun_lulus }}</td>

                                <td class="align-middle text-center small">{{ $alumni->hafalan_juz }} Juz</td>

                                <td class="align-middle text-center">
                                    <div class="custom-control custom-switch d-inline-block">
                                        <input type="checkbox"
                                               class="custom-control-input toggle-active"
                                               id="toggle-{{ $alumni->id }}"
                                               data-url="{{ route('admin.alumni.toggle-active', $alumni) }}"
                                               {{ $alumni->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                               for="toggle-{{ $alumni->id }}">
                                        </label>
                                    </div>
                                </td>

                                <td class="align-middle text-center">
                                    <a href="{{ route('admin.alumni.edit', $alumni) }}"
                                       class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Teks konfirmasi lewat data-attribute, biar nama ber-apostrof (mis. Ma'ruf) nggak merusak JS --}}
                                    <form action="{{ route('admin.alumni.destroy', $alumni) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Hapus alumni {{ $alumni->nama }}? Foto juga akan dihapus."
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
                                <td colspan="{{ $isSortable ? 10 : 9 }}" class="text-center py-4 text-muted">
                                    <i class="fas fa-user-graduate d-block mb-1" style="font-size:24px"></i>
                                    Belum ada data alumni
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination cuma di tampilan "Semua" --}}
        @if(!$isSortable && $alumnis->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">
                    {{ $alumnis->links() }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<style>
    #sortableAlumni[data-sortable="1"] tr { cursor: grab; }
    #sortableAlumni .custom-control,
    #sortableAlumni .custom-control * { cursor: pointer; }
    #sortableAlumni .btn { cursor: pointer; }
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
    const tbody = document.getElementById('sortableAlumni');

    // Kalau tabel kosong, nggak ada yang perlu di-init
    if (!tbody || !tbody.querySelector('tr[data-id]')) return;

    // Drag & drop: hanya aktif kalau filter tipe dipilih
    if (tbody.dataset.sortable === '1') {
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

                fetch('{{ route('admin.alumni.update-order') }}', {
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
    }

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
                showToast(d.is_active ? 'Alumni diaktifkan' : 'Alumni dinonaktifkan', 'success');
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