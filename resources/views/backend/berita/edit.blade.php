@extends('backend.layouts')
@section('title', 'Edit Berita')
@section('content')

<x-admin.page-header title="Edit Berita" subtitle="Perbarui artikel berita">
    <x-slot:actions>
        <a href="{{ route('admin.berita.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
            <x-lucide-arrow-left class="w-4 h-4" />
            Kembali
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
        @include('backend.berita.form')
    </form>
</div>
@endsection
