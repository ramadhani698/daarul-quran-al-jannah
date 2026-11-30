@extends('backend.layouts')

@section('title', 'Data Ekstrakurikuler')

@section('content')

<!-- Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Data Ekstrakurikuler</h1>
            </div>

            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.extracurriculars.create') }}"
                   class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Tambah Ekskul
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

        @php $groups = $extracurriculars->groupBy('category_id'); @endphp

        @forelse ($groups as $items)

            <div class="card card-outline card-primary">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title float-none mb-0">
                        {{ $items->first()->category->name ?? 'Tanpa Kategori' }}
                    </h3>
                    <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
                </div>

                <div class="card-body p-0">

                    <table class="table table-bordered table-striped mb-0">

                        <thead>
                            <tr>
                                <th width="5%" class="text-center"></th>
                                <th width="5%" class="text-center">No</th>
                                <th>Judul</th>
                                <th width="10%" class="text-center">Ikon</th>
                                <th width="10%" class="text-center">Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="sortable-ekskul">

                            @foreach ($items as $item)
                                <tr data-id="{{ $item->id }}">

                                    <td class="text-center align-middle">
                                        <i class="fas fa-grip-vertical text-muted"
                                           title="Geser untuk mengubah urutan"></i>
                                    </td>

                                    <td class="text-center align-middle row-number">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="align-middle">
                                        <strong>{{ $item->title }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->short_description }}
                                        </small>
                                    </td>

                                    <td class="text-center align-middle">
                                        <i class="{{ $item->icon }} fa-lg"></i>
                                    </td>

                                    <td class="text-center align-middle">
                                        <div class="custom-control custom-switch d-inline-block">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-active"
                                                   id="toggle-{{ $item->id }}"
                                                   data-url="{{ route('admin.extracurriculars.toggle-active', $item) }}"
                                                   {{ $item->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="toggle-{{ $item->id }}"></label>
                                        </div>
                                    </td>

                                    <td class="align-middle">
                                        <a href="{{ route('admin.extracurriculars.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.extracurriculars.destroy', $item->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Yakin ingin menghapus ekskul ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @empty

            <div class="card card-outline card-primary">
                <div class="card-body text-center text-muted py-5">
                    Belum ada data ekstrakurikuler
                </div>
            </div>

        @endforelse

    </div>
</section>

@endsection

@push('styles')
<style>
    .sortable-ekskul tr { cursor: grab; }
    .sortable-ekskul .btn { cursor: pointer; }
    .sortable-ekskul .custom-control,
    .sortable-ekskul .custom-control * { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Drag and drop: tiap kategori punya daftar sendiri
document.querySelectorAll('.sortable-ekskul').forEach(function (tbody) {
    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form, .custom-control',
        preventOnFilter: false,
        onEnd: function () {
            const rows = [...tbody.querySelectorAll('tr[data-id]')];
            const ids = rows.map(tr => tr.dataset.id);

            rows.forEach((tr, i) => {
                tr.querySelector('.row-number').textContent = i + 1;
            });

            fetch('{{ route('admin.extracurriculars.update-order') }}', {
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
        .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(d => {
            if (!d.success) throw new Error('Response tanpa success');
            showToast(d.is_active ? 'Ekskul diaktifkan' : 'Ekskul dinonaktifkan', 'success');
        })
        .catch(err => {
            console.error('Toggle gagal:', err);
            checkbox.checked = !checkbox.checked;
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
</script>
@endpush