@extends('backend.layouts')
@section('title', 'Tambah Alumni')
@section('content')

<x-admin.page-header title="Tambah Alumni" subtitle="Tambahkan data alumni baru">
    <x-slot:actions>
        <a href="{{ route('admin.alumni.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
            <x-lucide-arrow-left class="w-4 h-4" />
            Kembali
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.alumni.store') }}" method="POST" enctype="multipart/form-data">
        @include('backend.alumni.form')
    </form>
</div>
@endsection
