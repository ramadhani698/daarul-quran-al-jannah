@extends('backend.layouts')

@section('title', 'Data Kurikulum')

@section('content')

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Data Kurikulum</h1>
                </div>

                <!-- <div class="col-sm-6 text-right">

                    <a href="{{ route('admin.curiculum-item.create') }}"
                    class="btn btn-primary">

                        <i class="fas fa-plus"></i>
                        Tambah Item

                    </a>

                </div> -->

            </div>

        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    <button type="button"
                            class="close"
                            data-dismiss="alert">

                        <span>&times;</span>

                    </button>

                    {{ session('success') }}

                </div>

            @endif

            {{-- CARD SECTION --}}
            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h3 class="card-title mb-0">
                        Judul & Pengantar Kurikulum
                    </h3>

                    @if($section)

                        <a href="{{ route('admin.curiculum-section.edit', $section->id) }}"
                        class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>
                            Edit Judul & Pengantar

                        </a>

                    @else

                        <a href="{{ route('admin.curiculum-section.create') }}"
                        class="btn btn-primary btn-sm">

                            <i class="fas fa-plus"></i>
                            Tambah Judul & Pengantar

                        </a>

                    @endif

                </div>

                <div class="card-body">

                    @if($section)

                        <div class="mb-3">

                            <label class="font-weight-bold">
                                Judul
                            </label>

                            <p class="mb-0">
                                {{ $section->title }}
                            </p>

                        </div>

                        <div>

                            <label class="font-weight-bold">
                                Pengantar
                            </label>

                            <p class="mb-0">
                                {{ $section->intro }}
                            </p>

                        </div>

                    @else

                        <div class="text-center py-4">

                            <img
                                src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                width="120"
                                class="mb-3"
                            >

                            <h5 class="font-weight-bold">
                                Judul & Pengantar Belum Diisi
                            </h5>

                            <p class="text-muted mb-0">
                                Silakan isi judul dan pengantar terlebih dulu.
                            </p>

                        </div>

                    @endif

                </div>

            </div>

            {{-- CARD ITEM --}}
            <div class="card shadow-sm mt-4">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title float-none mb-0">Daftar Kurikulum</h3>

                    <div class="d-flex align-items-center">
                        <small class="text-muted mr-3 d-none d-md-inline">Geser baris untuk mengubah urutan tampil</small>
                        <a href="{{ route('admin.curiculum-item.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i>
                            Tambah Kurikulum
                        </a>
                    </div>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover table-bordered mb-0">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center"></th>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="15%">Ikon</th>
                                    <th width="20%">Judul</th>
                                    <th>Deskripsi</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="18%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="sortableCuriculum">

                                @forelse($items as $item)

                                    <tr data-id="{{ $item->id }}">

                                        <td class="text-center align-middle">
                                            <i class="fas fa-grip-vertical text-muted"
                                            title="Geser untuk mengubah urutan"></i>
                                        </td>

                                        <td class="text-center align-middle row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="align-middle text-center">
                                            <i class="{{ $item->icon }} fa-lg"></i>
                                        </td>

                                        <td class="align-middle">
                                            <strong>{{ $item->title }}</strong>
                                        </td>

                                        <td class="align-middle">
                                            {{ Str::limit($item->description, 100) }}
                                        </td>

                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-switch d-inline-block">
                                                <input type="checkbox"
                                                    class="custom-control-input toggle-active"
                                                    id="toggle-{{ $item->id }}"
                                                    data-url="{{ route('admin.curiculum-item.toggle-active', $item) }}"
                                                    {{ $item->is_active ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="toggle-{{ $item->id }}"></label>
                                            </div>
                                        </td>

                                        <td class="text-center align-middle">

                                            <a href="{{ route('admin.curiculum-item.edit', $item->id) }}"
                                            class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.curiculum-item.destroy', $item->id) }}"
                                                method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus kurikulum ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center py-5">

                                            <img
                                                src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                                width="120"
                                                class="mb-3"
                                            >

                                            <h5 class="font-weight-bold">
                                                Belum Ada Kurikulum
                                            </h5>

                                            <p class="text-muted mb-0">
                                                Silakan tambahkan item kurikulum.
                                            </p>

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
    #sortableCuriculum tr { cursor: grab; }
    #sortableCuriculum .btn { cursor: pointer; }
    #sortableCuriculum .custom-control,
    #sortableCuriculum .custom-control * { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableCuriculum');

if (tbody && tbody.querySelector('tr[data-id]')) {

    // Drag and drop urutan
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

            fetch('{{ route('admin.curiculum-item.update-order') }}', {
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
                showToast(d.is_active ? 'Item diaktifkan' : 'Item dinonaktifkan', 'success');
            })
            .catch(err => {
                console.error('Toggle gagal:', err);
                checkbox.checked = !checkbox.checked;
                showToast('Gagal mengubah status', 'danger');
            });
        });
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