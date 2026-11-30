@extends('backend.layouts')

@section('title', 'Kelola Gambar Benefit')

@section('content')

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Kelola Gambar Benefit</h1>
                </div>

                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.benefit.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.benefit-image.store-or-update') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Gambar Benefit</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            @foreach (['left' => 'Gambar Kiri', 'center' => 'Gambar Tengah', 'right' => 'Gambar Kanan'] as $pos => $label)
                                @php $image = $images[$pos] ?? null; @endphp

                                <div class="col-md-4 mb-3">
                                    <h6 class="font-weight-bold text-center mb-3">{{ $label }}</h6>

                                    <div class="border rounded p-2 text-center mb-2">
                                        @if($image)
                                            <img src="{{ asset('storage/' . $image->image) }}"
                                                 id="preview-{{ $pos }}"
                                                 class="img-fluid rounded shadow-sm"
                                                 style="height: 180px; width: 100%; object-fit: cover;">
                                        @else
                                            <img id="preview-{{ $pos }}"
                                                 class="img-fluid rounded shadow-sm d-none"
                                                 style="height: 180px; width: 100%; object-fit: cover;">
                                            <div class="py-5 text-muted" id="empty-{{ $pos }}">
                                                Belum Ada Gambar
                                            </div>
                                        @endif
                                    </div>

                                    <input type="file"
                                           name="{{ $pos }}_image"
                                           accept="image/*"
                                           class="form-control-file image-input"
                                           data-pos="{{ $pos }}">

                                    <small class="text-muted">
                                        {{ $image ? 'Pilih file untuk mengganti gambar.' : 'Pilih file untuk mengunggah.' }}
                                    </small>
                                </div>
                            @endforeach

                        </div>

                        <small class="text-muted">
                            Format JPG, PNG, atau WEBP, maksimal 2 MB. Slot yang tidak diisi tidak akan berubah.
                        </small>
                    </div>

                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </section>
@endsection

@push('scripts')
<script>
// Preview langsung pas file dipilih, sebelum disimpan
document.querySelectorAll('.image-input').forEach(input => {
    input.addEventListener('change', function () {
        const pos = this.dataset.pos;
        const file = this.files[0];
        if (!file) return;

        const preview = document.getElementById('preview-' + pos);
        const empty = document.getElementById('empty-' + pos);

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        if (empty) empty.classList.add('d-none');
    });
});
</script>
@endpush