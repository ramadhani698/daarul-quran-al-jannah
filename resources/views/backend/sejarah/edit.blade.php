@extends('backend.layouts')

@section('title', 'Edit ' . $sejarah->judul)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit {{ $sejarah->judul }}</h1>
            <p class="mt-1 text-base text-gray-500">{{ \App\Models\Sejarah::TIPE_LABELS[$sejarah->tipe] }}</p>
        </div>
        <a href="{{ route('admin.sejarah.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <x-lucide-arrow-left class="h-5 w-5" />
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-base text-green-700">
            <x-lucide-check-circle class="mt-0.5 h-5 w-5 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-base text-red-700">
            <x-lucide-alert-circle class="mt-0.5 h-5 w-5 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="xl:col-span-7">
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-gray-400">
                        <x-lucide-align-left class="h-4 w-4" />
                        Konten Teks
                    </div>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.sejarah.update', $sejarah) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Tipe</label>
                            <input type="text" value="{{ \App\Models\Sejarah::TIPE_LABELS[$sejarah->tipe] }}" disabled
                                   class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500 focus:outline-none">
                            <p class="mt-1 text-xs text-gray-500">Tipe tidak dapat diubah.</p>
                        </div>

                        <div>
                            <label for="judul" class="mb-1 block text-sm font-medium text-gray-700">Judul</label>
                            <input type="text" name="judul" id="judul"
                                   class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                                   value="{{ old('judul', $sejarah->judul) }}">
                            <x-form.error name="judul" />
                        </div>

                        <div>
                            <label for="konten" class="mb-1 block text-sm font-medium text-gray-700">Konten</label>
                            <textarea name="konten" id="konten" rows="10"
                                      class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('konten') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror">{{ old('konten', $sejarah->konten) }}</textarea>
                            <x-form.error name="konten" />
                        </div>

                        <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-base font-medium text-white transition-colors hover:bg-primary-700">
                                <x-lucide-save class="h-5 w-5" />
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.sejarah.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="space-y-6 xl:col-span-5">
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-gray-400">
                        <x-lucide-upload class="h-4 w-4" />
                        Tambah Gambar
                    </div>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.sejarah.images.store', $sejarah) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="gambar" class="mb-1 block text-sm font-medium text-gray-700">Gambar</label>
                            <input type="file" name="gambar" id="gambar" accept="image/*"
                                   class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('gambar') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror">
                            <p class="mt-1 text-xs text-gray-500">Format jpg, jpeg, png, webp. Maks 10MB.</p>
                            <x-form.error name="gambar" />
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-primary-700">
                            <x-lucide-plus class="h-4 w-4" />
                            Upload Gambar
                        </button>
                    </form>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-gray-400">
                        <x-lucide-images class="h-4 w-4" />
                        Gambar Carousel ({{ $sejarah->images->count() }})
                    </div>
                </div>
                <div class="p-6">
                    @forelse ($sejarah->images as $image)
                        <div class="flex flex-col gap-4 border-b border-gray-100 py-4 first:pt-0 last:border-b-0 last:pb-0 sm:flex-row sm:items-start">
                            <img src="{{ $image->url }}" alt="" class="h-20 w-20 shrink-0 rounded-xl object-cover">

                            <form action="{{ route('admin.images.update', $image) }}" method="POST" enctype="multipart/form-data" class="flex-1 space-y-3">
                                @csrf
                                @method('PUT')
                                <input type="file" name="gambar" accept="image/*"
                                       class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <input type="number" name="urutan" value="{{ $image->urutan }}" min="0" placeholder="Urutan"
                                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent sm:w-32">
                                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-50 px-4 py-2 text-sm font-medium text-primary-700 transition-colors hover:bg-primary-100">
                                        <x-lucide-save class="h-4 w-4" />
                                        Simpan
                                    </button>
                                </div>
                            </form>

                            <form action="{{ route('admin.images.destroy', $image) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-50 px-4 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-100">
                                    <x-lucide-trash-2 class="h-4 w-4" />
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="py-10 text-center text-gray-400">
                            <x-lucide-image class="mx-auto mb-3 h-12 w-12 text-gray-200" />
                            <p class="text-base font-medium">Belum ada gambar.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
