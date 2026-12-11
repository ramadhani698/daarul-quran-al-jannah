@extends('backend.layouts')

@section('title', 'Organisasi Santri')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-organisasi.css') }}?v={{ @filemtime(public_path('css/admin-organisasi.css')) }}">
@endpush

@section('content')
@php
    $jumlah = [
        'ostdaqu'  => count($ostdaquPositions),
        'mudabbir' => collect($mudabbir)->sum(fn ($grup) => count($grup)),
        'kelas'    => count($ketuaKelas),
        'asrama'   => count($ketuaAsrama),
    ];
@endphp

<div class="container-fluid dq-org py-3">

    {{-- Header --}}
    <div class="dq-org__head">
        <h1>Organisasi Santri</h1>
        <p>Kelola susunan pengurus, mudabbir, ketua kelas, dan ketua asrama.</p>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    {{-- Tab --}}
    <ul class="nav nav-pills dq-tabs" id="organisasi-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab-ostdaqu-link" data-toggle="tab" href="#tab-ostdaqu" role="tab">
                <i class="fas fa-mosque"></i> OSTDAQU <span class="dq-tab__count">{{ $jumlah['ostdaqu'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-mudabbir-link" data-toggle="tab" href="#tab-mudabbir" role="tab">
                <i class="fas fa-user-tie"></i> Mudabbir <span class="dq-tab__count">{{ $jumlah['mudabbir'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-ketua-kelas-link" data-toggle="tab" href="#tab-ketua-kelas" role="tab">
                <i class="fas fa-book"></i> Ketua Kelas <span class="dq-tab__count">{{ $jumlah['kelas'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-ketua-asrama-link" data-toggle="tab" href="#tab-ketua-asrama" role="tab">
                <i class="fas fa-building"></i> Ketua Asrama <span class="dq-tab__count">{{ $jumlah['asrama'] }}</span>
            </a>
        </li>
    </ul>

    <div class="tab-content" id="organisasi-tabs-content">

        {{-- TAB: OSTDAQU (tree) --}}
        <div class="tab-pane fade show active" id="tab-ostdaqu" role="tabpanel">
            <div class="org-toolbar">
                <p>Susunan pengurus OSTDAQU. Ketua di puncak, jabatan lain di bawahnya.</p>
                <a href="{{ route('admin.organisasi-santri.ostdaqu.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Jabatan
                </a>
            </div>

            @include('backend.organisasi-santri.ostdaqu._tree', ['ostdaquPositions' => $ostdaquPositions])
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
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Pertahankan tab aktif setelah redirect (misal setelah tambah/ubah/hapus)
        let activeTab = localStorage.getItem('organisasiSantriActiveTab');
        if (activeTab) {
            $('#organisasi-tabs a[href="' + activeTab + '"]').tab('show');
        }

        $('#organisasi-tabs a').on('click', function () {
            localStorage.setItem('organisasiSantriActiveTab', $(this).attr('href'));
        });
    });
</script>
@endpush