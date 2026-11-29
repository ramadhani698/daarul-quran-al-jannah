@extends('backend.layouts')

@section('title', 'Tambah ' . $label)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah {{ $label }}</h1>
            <p class="mt-1 text-base text-gray-500">Lengkapi judul dan konten untuk bagian ini.</p>
        </div>
        <a href="{{ route('admin.sejarah.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <x-lucide-arrow-left class="h-5 w-5" />
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-base text-red-700">
            <x-lucide-alert-circle class="mt-0.5 h-5 w-5 shrink-0" />
            <span>Periksa kembali input yang Anda masukkan.</span>
        </div>
    @endif

    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.sejarah.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="tipe" value="{{ $tipe }}">

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Tipe</label>
                <input type="text" value="{{ $label }}" disabled
                       class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500 focus:outline-none">
            </div>

            <div>
                <label for="judul" class="mb-1 block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="judul" id="judul"
                       class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                       value="{{ old('judul') }}" placeholder="Mis. {{ $label }}">
                <x-form.error name="judul" />
            </div>

            <div>
                <label for="konten" class="mb-1 block text-sm font-medium text-gray-700">Konten</label>
                <textarea name="konten" id="konten" rows="8"
                          class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('konten') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror">{{ old('konten') }}</textarea>
                <x-form.error name="konten" />
            </div>

            <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-base font-medium text-white transition-colors hover:bg-primary-700">
                    <x-lucide-save class="h-5 w-5" />
                    Simpan
                </button>
                <a href="{{ route('admin.sejarah.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <div class="flex items-start gap-3 rounded-xl border border-primary-100 bg-primary-50 px-5 py-4 text-base text-primary-700">
        <x-lucide-info class="mt-0.5 h-5 w-5 shrink-0" />
        <span>Setelah data ini disimpan, Anda bisa menambahkan gambar carousel di halaman <strong>Edit</strong>.</span>
    </div>
</div>
@endsection
