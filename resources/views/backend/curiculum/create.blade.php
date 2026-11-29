@extends('backend.layouts')
@section('title', 'Tambah Kurikulum Section')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Kurikulum Section</h1>
        <p class="text-sm text-gray-500 mt-0.5">Buat section kurikulum baru</p>
    </div>
    <a href="{{ route('admin.curiculum-section.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.curiculum-section.store') }}" method="POST">
        @csrf
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
                <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
                Mohon periksa kembali form di bawah
            </div>
        @endif
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full px-3 py-2 border @error('title') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                       placeholder="Masukkan judul section">
                <x-form.error name="title" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Intro / Deskripsi</label>
                <textarea name="intro" rows="4"
                          class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                          placeholder="Masukkan deskripsi intro">{{ old('intro') }}</textarea>
                <x-form.error name="intro" />
            </div>
        </div>
        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-save class="w-4 h-4" />
                Simpan
            </button>
            <a href="{{ route('admin.curiculum-section.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
