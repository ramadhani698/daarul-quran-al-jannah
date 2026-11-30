@extends('backend.layouts')
@section('title', 'Tambah Ketua Asrama')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Ketua Asrama</h1>
    </div>
    <a href="{{ route('admin.organisasi-santri.ketua-asrama.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.organisasi-santri.ketua-asrama.store') }}" method="POST">
        @include('backend.organisasi-santri.ketua-asrama._form')
    </form>
</div>
@endsection
