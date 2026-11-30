@extends('backend.layouts')

@section('title', 'Organisasi Santri')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 mb-0 font-weight-bold">Organisasi Santri</h1>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    {{-- Card dengan Tabs --}}
    <div class="card">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" id="organisasi-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="tab-ostdaqu-link" data-toggle="tab" href="#tab-ostdaqu" role="tab">
                        <i class="fas fa-mosque mr-1"></i> OSTDAQU
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-mudabbir-link" data-toggle="tab" href="#tab-mudabbir" role="tab">
                        <i class="fas fa-user-tie mr-1"></i> Mudabbir
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-ketua-kelas-link" data-toggle="tab" href="#tab-ketua-kelas" role="tab">
                        <i class="fas fa-book mr-1"></i> Ketua Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-ketua-asrama-link" data-toggle="tab" href="#tab-ketua-asrama" role="tab">
                        <i class="fas fa-building mr-1"></i> Ketua Asrama
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="organisasi-tabs-content">

                {{-- TAB: OSTDAQU (tree / tabel) --}}
                <div class="tab-pane fade show active" id="tab-ostdaqu" role="tabpanel">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <a href="{{ route('admin.organisasi-santri.ostdaqu.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Jabatan
                        </a>
                    </div>

                    <div id="ostdaqu-view-tree">
                        @include('backend.organisasi-santri.ostdaqu._tree', ['ostdaquPositions' => $ostdaquPositions])
                    </div>

                    <div id="ostdaqu-view-table" class="d-none">
                        {{-- PENTING: di _table.blade.php, hapus blok tombol "Tambah Jabatan" paling atas
                             (div.d-flex.justify-content-end), karena tombolnya sekarang ada di toolbar ini. --}}
                        @include('backend.organisasi-santri.ostdaqu._table', ['ostdaquPositions' => $ostdaquPositions])
                    </div>
                </div>

                {{-- TAB: MUDABBIR --}}
                <div class="tab-pane fade" id="tab-mudabbir" role="tabpanel">
                    @include('backend.organisasi-santri.mudabbir._table', ['mudabbir' => $mudabbir])
                </div>

                {{-- TAB: KETUA KELAS --}}
                <div class="tab-pane fade" id="tab-ketua-kelas" role="tabpanel">
                    @include('backend.organisasi-santri.ketua-kelas._table', ['ketuaKelas' => $ketuaKelas])
                </div>

                {{-- TAB: KETUA ASRAMA --}}
                <div class="tab-pane fade" id="tab-ketua-asrama" role="tabpanel">
                    @include('backend.organisasi-santri.ketua-asrama._table', ['ketuaAsrama' => $ketuaAsrama])
                </div>

            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        // Pertahankan tab aktif setelah redirect (misal setelah create/update/delete)
        let activeTab = localStorage.getItem('organisasiSantriActiveTab');
        if (activeTab) {
            $('#organisasi-tabs a[href="' + activeTab + '"]').tab('show');
        }

        $('#organisasi-tabs a').on('click', function () {
            localStorage.setItem('organisasiSantriActiveTab', $(this).attr('href'));
        });

        // Toggle tampilan OSTDAQU: tree / tabel (pilihan diingat)
        function setOstdaquView(view) {
            if (view !== 'tree' && view !== 'table') view = 'tree';

            $('#ostdaqu-view-tree').toggleClass('d-none', view !== 'tree');
            $('#ostdaqu-view-table').toggleClass('d-none', view !== 'table');
            $('#ostdaqu-view-switch button').removeClass('active')
                .filter('[data-view="' + view + '"]').addClass('active');

            localStorage.setItem('ostdaquView', view);
        }

        setOstdaquView(localStorage.getItem('ostdaquView') || 'tree');

        $('#ostdaqu-view-switch button').on('click', function () {
            setOstdaquView($(this).data('view'));
        });
    });
</script>
@endpush