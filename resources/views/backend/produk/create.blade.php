@extends('backend.layouts')

@section('title', 'Tambah Produk')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Produk</h1>
            <p class="mt-1 text-base text-gray-500">Lengkapi informasi produk yang akan ditampilkan di website.</p>
        </div>
        <a href="{{ route('admin.produk.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <x-lucide-arrow-left class="h-5 w-5" />
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('backend.produk._form')
        </form>
    </div>
</div>
@endsection
