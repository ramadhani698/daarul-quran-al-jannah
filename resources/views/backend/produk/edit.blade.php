@extends('backend.layouts')

@section('title', 'Edit Produk')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
            <p class="mt-1 text-base text-gray-500">Perbarui informasi produk yang tampil di website.</p>
        </div>
        <a href="{{ route('admin.produk.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <x-lucide-arrow-left class="h-5 w-5" />
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('backend.produk._form')
        </form>
    </div>
</div>
@endsection
