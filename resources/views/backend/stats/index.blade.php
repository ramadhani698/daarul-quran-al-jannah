@extends('backend.layouts')

@section('title', 'Kelola Stats')

@section('content')

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Kelola Stats</h1>
                    <small class="text-muted">Section statistik halaman utama</small>
                </div>

                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.stats.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Stat
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            {{-- Alert Success --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ session('success') }}
                </div>
            @endif

            {{-- Preview Section --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title text-muted text-uppercase small mb-0">
                        <i class="fas fa-eye mr-1"></i> Preview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row justify-content-center" id="statsPreview">
                        @foreach ($stats->where('is_active', true)->sortBy('order') as $stat)
                            <div class="col-6 col-md-3 mb-3">
                                <div class="text-center p-3 rounded border bg-white">
                                    <div class="mb-2" style="font-size: 1.75rem; color: #4f46e5;">
                                        <i class="{{ $stat->icon }}"></i>
                                    </div>
                                    <div class="h5 font-weight-bold mb-0">{{ $stat->number }}</div>
                                    <div class="text-muted small">{{ $stat->label }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p id="previewEmpty"
                       class="text-center text-muted mb-0 {{ $stats->where('is_active', true)->count() ? 'd-none' : '' }}">
                        Belum ada stat yang aktif.
                    </p>
                </div>
            </div>

            {{-- Table --}}
            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Daftar Stats</h3>
                    <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0" id="statsTable">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center"></th>
                                    <th width="10%" class="text-center">Ikon</th>
                                    <th class="text-center">Angka</th>
                                    <th class="text-center">Label</th>
                                    <th width="10%" class="text-center">Urutan</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="sortableStats">
                                @forelse ($stats as $stat)
                                    <tr data-id="{{ $stat->id }}"
                                        data-icon="{{ $stat->icon }}"
                                        data-number="{{ $stat->number }}"
                                        data-label="{{ $stat->label }}">

                                        <td class="text-center align-middle">
                                            <i class="fas fa-grip-vertical text-muted drag-handle"
                                               title="Geser untuk mengubah urutan"></i>
                                        </td>

                                        <td class="text-center align-middle">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded"
                                                 style="width:38px;height:38px;background:#eef2ff;">
                                                <i class="{{ $stat->icon }}" style="color:#4f46e5;font-size:1.1rem;"></i>
                                            </div>
                                        </td>

                                        <td class="text-center align-middle font-weight-bold">{{ $stat->number }}</td>

                                        <td class="text-center align-middle">{{ $stat->label }}</td>

                                        <td class="text-center align-middle">
                                            <span class="badge badge-secondary row-number">{{ $stat->order }}</span>
                                        </td>

                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-switch d-inline-block">
                                                <input type="checkbox"
                                                    class="custom-control-input toggle-active"
                                                    id="toggle-{{ $stat->id }}"
                                                    data-url="{{ route('admin.stats.toggle-active', $stat) }}"
                                                    {{ $stat->is_active ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="toggle-{{ $stat->id }}"></label>
                                            </div>
                                        </td>

                                        <td class="text-center align-middle">
                                            <a href="{{ route('admin.stats.edit', $stat) }}"
                                               class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.stats.destroy', $stat) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Hapus stat ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fas fa-chart-bar fa-2x mb-2 d-block" style="opacity:.25;"></i>
                                            Belum ada data stat. <a href="{{ route('admin.stats.create') }}">Tambah sekarang</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('styles')
<style>
    #sortableStats tr { cursor: grab; }
    #sortableStats .custom-control,
    #sortableStats .custom-control * { cursor: pointer; }
    #sortableStats .btn { cursor: pointer; }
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
    const tbody        = document.getElementById('sortableStats');
    const preview      = document.getElementById('statsPreview');
    const previewEmpty = document.getElementById('previewEmpty');

    // Kalau tabel kosong, nggak ada yang perlu di-init
    if (!tbody || !tbody.querySelector('tr[data-id]')) return;

    // Bangun ulang kartu preview dari kondisi tabel saat ini
    // (urutan sesuai posisi baris, hanya yang saklarnya aktif)
    function renderPreview() {
        preview.innerHTML = '';
        let count = 0;

        tbody.querySelectorAll('tr[data-id]').forEach(function (tr) {
            if (!tr.querySelector('.toggle-active').checked) return;
            count++;

            const col  = document.createElement('div');
            col.className = 'col-6 col-md-3 mb-3';

            const box  = document.createElement('div');
            box.className = 'text-center p-3 rounded border bg-white';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'mb-2';
            iconWrap.style.cssText = 'font-size:1.75rem;color:#4f46e5;';
            const icon = document.createElement('i');
            icon.className = tr.dataset.icon;
            iconWrap.appendChild(icon);

            const number = document.createElement('div');
            number.className = 'h5 font-weight-bold mb-0';
            number.textContent = tr.dataset.number;

            const label = document.createElement('div');
            label.className = 'text-muted small';
            label.textContent = tr.dataset.label;

            box.append(iconWrap, number, label);
            col.appendChild(box);
            preview.appendChild(col);
        });

        previewEmpty.classList.toggle('d-none', count > 0);
    }

    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form, .custom-control',
        preventOnFilter: false,
        onEnd: function () {
            const rows = [...tbody.querySelectorAll('tr[data-id]')];
            const ids  = rows.map(tr => tr.dataset.id);

            // update nomor urut & preview di layar langsung
            rows.forEach((tr, i) => {
                tr.querySelector('.row-number').textContent = i + 1;
            });
            renderPreview();

            fetch('{{ route('admin.stats.update-order') }}', {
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

            renderPreview();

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
                showToast(d.is_active ? 'Statistik diaktifkan' : 'Statistik dinonaktifkan', 'success');
            })
            .catch(() => {
                checkbox.checked = !checkbox.checked;   // balikin saklar kalau gagal
                renderPreview();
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