@extends('backend.layouts')
@section('title', 'Kelola Gambar Benefit')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kelola Gambar Benefit</h1>
        <p class="text-sm text-gray-500 mt-0.5">Upload 3 gambar benefit (kiri, tengah, kanan)</p>
    </div>
    <a href="{{ route('admin.benefit.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <form action="{{ route('admin.benefit-image.store-or-update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
                <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
                Mohon periksa kembali form di bawah
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Kiri --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Kiri</label>
                <img id="previewLeft"
                     src="{{ isset($images['left']) ? asset('storage/' . $images['left']->image) : '' }}"
                     class="w-full h-40 object-cover rounded-xl mb-2 {{ isset($images['left']) ? '' : 'hidden' }}">
                <input type="file" name="left_image" id="leftImageInput" accept="image/*"
                       class="w-full px-3 py-2 border @error('left_image') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <x-form.error name="left_image" />
            </div>

            {{-- Tengah --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Tengah</label>
                <img id="previewCenter"
                     src="{{ isset($images['center']) ? asset('storage/' . $images['center']->image) : '' }}"
                     class="w-full h-40 object-cover rounded-xl mb-2 {{ isset($images['center']) ? '' : 'hidden' }}">
                <input type="file" name="center_image" id="centerImageInput" accept="image/*"
                       class="w-full px-3 py-2 border @error('center_image') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <x-form.error name="center_image" />
            </div>

            {{-- Kanan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Kanan</label>
                <img id="previewRight"
                     src="{{ isset($images['right']) ? asset('storage/' . $images['right']->image) : '' }}"
                     class="w-full h-40 object-cover rounded-xl mb-2 {{ isset($images['right']) ? '' : 'hidden' }}">
                <input type="file" name="right_image" id="rightImageInput" accept="image/*"
                       class="w-full px-3 py-2 border @error('right_image') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <x-form.error name="right_image" />
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
            <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-save class="w-4 h-4" />
                {{ count($images) >= 3 ? 'Update Gambar' : 'Simpan Gambar' }}
            </button>
            <a href="{{ route('admin.benefit.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
function setupPreview(inputId, previewId) {
    document.getElementById(inputId).addEventListener('change', function(e) {
        const preview = document.getElementById(previewId);
        if (e.target.files[0]) { preview.src = URL.createObjectURL(e.target.files[0]); preview.classList.remove('hidden'); }
    });
}
setupPreview('leftImageInput', 'previewLeft');
setupPreview('centerImageInput', 'previewCenter');
setupPreview('rightImageInput', 'previewRight');
</script>
@endpush
