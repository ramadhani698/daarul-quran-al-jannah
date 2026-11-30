@extends('backend.layouts')
@section('title', 'Edit Carousel')
@section('content')

<x-admin.page-header title="Edit Carousel" subtitle="Perbarui gambar carousel homepage">
    <x-slot:actions>
        <a href="{{ route('admin.carousel.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
            <x-lucide-arrow-left class="w-4 h-4" />
            Kembali
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
                <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
                Mohon periksa kembali form di bawah
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Saat Ini</label>
                <img src="{{ asset('storage/' . $carousel->image) }}" id="previewImage"
                     class="w-full max-h-48 object-cover rounded-xl mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar <span class="text-gray-500 font-normal">(opsional)</span></label>
                <input type="file" name="image" id="imageInput" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <x-form.error name="image" />
            </div>

            <div class="flex items-center pt-2 md:col-span-2">
                <x-admin.form-toggle 
                    name="is_active" 
                    label="Aktifkan Carousel" 
                    description="Tampilkan banner ini di homepage pengunjung (urutan diatur melalui drag-and-drop di daftar)" 
                    :checked="(bool)$carousel->is_active" 
                />
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-save class="w-4 h-4" />
                Update Carousel
            </button>
            <a href="{{ route('admin.carousel.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
        </div>
    </form>
</div>

@endsection
@push('scripts')
<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const img = document.getElementById('previewImage');
    if (e.target.files[0]) img.src = URL.createObjectURL(e.target.files[0]);
});
</script>
@endpush
