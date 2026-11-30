@extends('backend.layouts')
@section('title', 'Edit Alumni')
@section('content')

<x-admin.page-header title="Edit Alumni" subtitle="Perbarui data alumni">
    <x-slot:actions>
        <a href="{{ route('admin.alumni.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
            <x-lucide-arrow-left class="w-4 h-4" />
            Kembali
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.alumni.update', $alumni) }}" method="POST" enctype="multipart/form-data">
        @include('backend.alumni.form')
    </form>
</div>
@endsection
