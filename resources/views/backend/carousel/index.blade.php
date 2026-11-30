@extends('backend.layouts')

@section('title', 'Banner Beranda')

@section('content')

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Banner Beranda</h1>
                </div>

                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Banner
                    </a>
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

            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        Daftar Banner
                    </h3>
                    <small class="text-muted">Geser baris untuk mengubah urutan tampil</small>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center"></th>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="25%" class="text-center">Gambar</th>
                                    <th width="15%" class="text-center">Status</th>
                                    <th width="20%" class="text-center">Dibuat</th>
                                    <th width="30%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="sortableCarousel">

                                @forelse ($carousels as $carousel)

                                    <tr data-id="{{ $carousel->id }}">
                                        <td class="text-center align-middle">
                                            <i class="fas fa-grip-vertical text-muted drag-handle"
                                               title="Geser untuk mengubah urutan"></i>
                                        </td>

                                        <td class="text-center align-middle row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="align-middle text-center">
                                            <img
                                                src="{{ asset('storage/' . $carousel->image) }}"
                                                alt="Gambar Banner"
                                                class="img-fluid rounded shadow-sm"
                                                style="width: 180px; height: 100px; object-fit: cover;"
                                            >
                                        </td>

                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-switch d-inline-block">
                                                <input type="checkbox"
                                                    class="custom-control-input toggle-active"
                                                    id="toggle-{{ $carousel->id }}"
                                                    data-url="{{ route('admin.carousel.toggle-active', $carousel) }}"
                                                    {{ $carousel->is_active ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="toggle-{{ $carousel->id }}"></label>
                                            </div>
                                        </td>

                                        <td class="text-center align-middle">
                                            {{ $carousel->created_at->format('d M Y') }}
                                        </td>

                                        <td class="text-center align-middle">

                                            <a href="{{ route('admin.carousel.edit', $carousel->id) }}"
                                               class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form
                                                action="{{ route('admin.carousel.destroy', $carousel->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus banner ini?')"
                                                >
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
                                                Belum Ada Banner
                                            </h5>

                                            <p class="text-muted mb-0">
                                                Silakan tambahkan banner baru.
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
    #sortableCarousel .custom-control,
    #sortableCarousel .custom-control * { cursor: pointer; }
    #sortableCarousel tr { cursor: grab; }
    #sortableCarousel .btn { cursor: pointer; }
    .sortable-chosen,
    .sortable-drag { cursor: grabbing !important; }
    .sortable-ghost { opacity: .4; background: #f4f6f9; }
</style>
@endpush

@push('scripts')
{{-- SortableJS untuk drag & drop urutan --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableCarousel');

if (tbody && tbody.querySelector('tr[data-id]')) {
    Sortable.create(tbody, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        filter: '.btn, form, .custom-control',
        preventOnFilter: false,
        onEnd: function () {
            const rows = [...tbody.querySelectorAll('tr[data-id]')];
            const ids = rows.map(tr => tr.dataset.id);

            // update nomor urut di layar langsung
            rows.forEach((tr, i) => {
                tr.querySelector('.row-number').textContent = i + 1;
            });

            fetch('{{ route('admin.carousel.update-order') }}', {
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
                showToast(d.is_active ? 'Banner diaktifkan' : 'Banner dinonaktifkan', 'success');
            })
            .catch(() => {
                checkbox.checked = !checkbox.checked;   // balikin saklar kalau gagal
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