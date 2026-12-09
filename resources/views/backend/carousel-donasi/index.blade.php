@extends('backend.layouts')

@section('title', 'Carousel Donasi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 d-inline-block">Carousel Donasi</h5>
            <small class="text-muted ml-3">Geser baris untuk mengubah urutan tampil</small>
        </div>
        <a href="{{ route('admin.carousel-donasi.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Banner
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

        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width:40px"></th>
                        <th style="width:50px" class="text-center">#</th>
                        <th style="width:160px" class="text-center">Gambar</th>
                        <th>Judul / Tujuan</th>
                        <th style="width:100px" class="text-center">Status</th>
                        <th style="width:170px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sortableCarouselDonasi">
                    @forelse ($carousels as $c)
                        <tr data-id="{{ $c->id }}">
                            <td class="text-center align-middle">
                                <i class="fas fa-grip-vertical text-muted drag-handle"
                                   title="Geser untuk mengubah urutan"></i>
                            </td>

                            <td class="text-center align-middle row-number">{{ $loop->iteration }}</td>

                            <td class="text-center align-middle">
                                <img src="{{ asset('storage/' . $c->gambar) }}" alt="{{ $c->judul }}"
                                     class="img-fluid rounded" style="max-height:70px" draggable="false">
                            </td>

                            <td class="align-middle">
                                <div class="font-weight-bold">{{ $c->judul ?: '(tanpa judul)' }}</div>
                                @if ($c->isProgram())
                                    <div class="small text-muted">
                                        Program: {{ $c->program?->nama_program ?? '-' }}
                                    </div>
                                    @if ($c->program && ($c->program->trashed() || !$c->program->is_active))
                                        <span class="badge badge-warning">Program nonaktif/arsip, tidak tampil</span>
                                    @endif
                                @else
                                    <span class="badge badge-secondary">Promosi (tidak bisa diklik)</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                <div class="custom-control custom-switch d-inline-block">
                                    <input type="checkbox"
                                           class="custom-control-input toggle-active"
                                           id="toggle-{{ $c->id }}"
                                           data-url="{{ route('admin.carousel-donasi.toggle-active', $c) }}"
                                           {{ $c->is_aktif ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="toggle-{{ $c->id }}"></label>
                                </div>
                            </td>

                            <td class="text-center align-middle">
                                <a href="{{ route('admin.carousel-donasi.edit', $c) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.carousel-donasi.destroy', $c) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus banner ini? Gambarnya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada banner.</td>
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
    #sortableCarouselDonasi tr { cursor: grab; }
    #sortableCarouselDonasi .custom-control,
    #sortableCarouselDonasi .custom-control * { cursor: pointer; }
    #sortableCarouselDonasi .btn { cursor: pointer; }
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
    const tbody = document.getElementById('sortableCarouselDonasi');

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

            fetch('{{ route('admin.carousel-donasi.update-order') }}', {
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
                showToast(d.is_aktif ? 'Banner diaktifkan' : 'Banner dinonaktifkan', 'success');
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