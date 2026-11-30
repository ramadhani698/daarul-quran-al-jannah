@extends('backend.layouts')
@section('title', 'Tambah Info Santri')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Info Santri</h1>
        <p class="text-sm text-gray-500 mt-0.5">Tambahkan informasi prestasi santri</p>
    </div>
    <a href="{{ route('admin.info-santri.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.info-santri.store') }}" method="POST" enctype="multipart/form-data">
        @include('backend.info-santri._form')
    </form>
</div>
@endsection
