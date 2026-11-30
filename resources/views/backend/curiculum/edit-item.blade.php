@extends('backend.layouts')

@section('title', 'Edit Kurikulum Item')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Kurikulum Item</h1>
            <p class="mt-1 text-base text-gray-500">Perbarui item kurikulum yang tampil di website.</p>
        </div>
        <a href="{{ route('admin.curiculum-section.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <x-lucide-arrow-left class="h-5 w-5" />
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.curiculum-item.update', $item->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="icon" class="mb-1 block text-sm font-medium text-gray-700">Icon <span class="text-red-500">*</span></label>
                <input type="text" name="icon" id="icon"
                       class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('icon') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                       value="{{ old('icon', $item->icon) }}" placeholder="Contoh: fas fa-quran">
                <p class="mt-1 text-xs text-gray-500">Gunakan class icon Font Awesome.</p>
                <x-form.error name="icon" />
            </div>

            <div>
                <label for="title" class="mb-1 block text-sm font-medium text-gray-700">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title"
                       class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('title') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                       value="{{ old('title', $item->title) }}" placeholder="Masukkan judul kurikulum">
                <x-form.error name="title" />
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="5"
                          class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent @error('description') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                          placeholder="Masukkan deskripsi kurikulum">{{ old('description', $item->description) }}</textarea>
                <x-form.error name="description" />
            </div>

            <div>
                <label for="order" class="mb-1 block text-sm font-medium text-gray-700">Urutan <span class="text-red-500">*</span></label>
                <input type="number" name="order" id="order" min="1"
                       class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent sm:w-40 @error('order') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror"
                       value="{{ old('order', $item->order) }}" placeholder="Urutan">
                <x-form.error name="order" />
            </div>

            <div class="flex items-center gap-3">
                <label class="relative inline-flex cursor-pointer items-center">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                    <span class="h-6 w-11 rounded-full bg-gray-200 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:bg-primary-600 peer-checked:after:translate-x-full peer-focus:ring-2 peer-focus:ring-primary-500"></span>
                </label>
                <span class="text-sm font-medium text-gray-700">Aktifkan item ini</span>
            </div>

            <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-base font-medium text-white transition-colors hover:bg-primary-700">
                    <x-lucide-save class="h-5 w-5" />
                    Update
                </button>
                <a href="{{ route('admin.curiculum-section.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-2.5 text-base font-medium text-gray-700 transition-colors hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
