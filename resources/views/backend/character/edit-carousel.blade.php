@extends('backend.layouts')
@section('title', 'Edit Carousel Karakter')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Carousel Karakter</h1>
        <p class="text-sm text-gray-500 mt-0.5">Perbarui gambar carousel karakter santri</p>
    </div>
    <a href="{{ route('admin.character-section.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.character-carousel.update', $characterCarousel) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
                <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
                Mohon periksa kembali form di bawah
            </div>
        @endif
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Saat Ini</label>
                <img src="{{ asset('storage/' . $characterCarousel->image) }}" id="previewImage"
                     class="w-full max-h-48 object-cover rounded-xl mb-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar <span class="text-gray-500 font-normal">(opsional)</span></label>
                <input type="file" name="image" id="imageInput" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <x-form.error name="image" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $characterCarousel->judul) }}"
                       class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
                <x-form.error name="judul" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">{{ old('deskripsi', $characterCarousel->deskripsi) }}</textarea>
                <x-form.error name="deskripsi" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', $characterCarousel->order) }}" min="0"
                           class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                               {{ old('is_active', $characterCarousel->is_active) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                    </label>
                    <span class="text-sm text-gray-700">Aktifkan</span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-save class="w-4 h-4" />
                Update
            </button>
            <a href="{{ route('admin.character-section.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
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
