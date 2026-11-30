@extends('backend.layouts')

@section('title', 'Pendidikan Karakter')

@section('content')

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pendidikan Karakter</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            @endif

            {{-- CARD JUDUL & PENJELASAN --}}
            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h3 class="card-title float-none mb-0">
                        Judul & Penjelasan
                    </h3>

                    @if($section)
                        <a href="{{ route('admin.character-section.edit', $section) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                            Edit
                        </a>
                    @else
                        <a href="{{ route('admin.character-section.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i>
                            Isi Sekarang
                        </a>
                    @endif

                </div>

                <div class="card-body">

                    @if($section)

                        <div class="mb-3">
                            <label class="font-weight-bold">Judul Bagian</label>
                            <p class="mb-0">{{ $section->section_title }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="font-weight-bold">Judul Utama</label>
                            <p class="mb-0">{{ $section->title }}</p>
                        </div>

                        <div>
                            <label class="font-weight-bold">Penjelasan</label>
                            <p class="mb-0">{{ $section->description }}</p>
                        </div>

                    @else

                        <div class="text-center py-4">
                            <img
                                src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                width="120"
                                class="mb-3"
                            >
                            <h5 class="font-weight-bold">Judul & Penjelasan Belum Diisi</h5>
                            <p class="text-muted mb-0">
                                Silakan isi judul dan penjelasan terlebih dahulu.
                            </p>
                        </div>

                    @endif

                </div>

            </div>

            {{-- CARD FOTO SLIDE --}}
            <div class="card shadow-sm mt-4">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <div>
                        <h3 class="card-title float-none mb-0">Foto Slide Pendidikan Karakter</h3>
                        <small class="text-muted d-block">Geser baris untuk mengubah urutan tampil</small>
                    </div>

                    <a href="{{ route('admin.character-carousel.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i>
                        Tambah Foto
                    </a>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover table-bordered mb-0">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center"></th>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%" class="text-center">Foto</th>
                                    <th>Judul Foto</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="sortableCharacter">

                                @forelse($carousels as $carousel)

                                    <tr data-id="{{ $carousel->id }}">

                                        <td class="text-center align-middle">
                                            <i class="fas fa-grip-vertical text-muted"
                                               title="Geser untuk mengubah urutan"></i>
                                        </td>

                                        <td class="text-center align-middle row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="text-center align-middle">
                                            <img
                                                src="{{ asset('storage/' . $carousel->image) }}"
                                                alt="{{ $carousel->title }}"
                                                class="rounded shadow-sm"
                                                style="width: 140px; height: 80px; object-fit: cover;"
                                            >
                                        </td>

                                        <td class="align-middle">
                                            {{ $carousel->title }}
                                        </td>

                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-switch d-inline-block">
                                                <input type="checkbox"
                                                       class="custom-control-input toggle-active"
                                                       id="toggle-{{ $carousel->id }}"
                                                       data-url="{{ route('admin.character-carousel.toggle-active', $carousel) }}"
                                                       {{ $carousel->is_active ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="toggle-{{ $carousel->id }}"></label>
                                            </div>
                                        </td>

                                        <td class="text-center align-middle">

                                            <a href="{{ route('admin.character-carousel.edit', $carousel->id) }}"
                                               class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.character-carousel.destroy', $carousel->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center py-5">

                                            <img
                                                src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                                width="120"
                                                class="mb-3"
                                            >

                                            <h5 class="font-weight-bold">
                                                Belum Ada Foto Slide
                                            </h5>

                                            <p class="text-muted mb-0">
                                                Silakan tambahkan foto untuk pendidikan karakter.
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
    #sortableCharacter tr { cursor: grab; }
    #sortableCharacter .btn { cursor: pointer; }
    #sortableCharacter .custom-control,
    #sortableCharacter .custom-control * { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableCharacter');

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

            fetch('{{ route('admin.character-carousel.update-order') }}', {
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
                showToast(d.is_active ? 'Foto diaktifkan' : 'Foto dinonaktifkan', 'success');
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