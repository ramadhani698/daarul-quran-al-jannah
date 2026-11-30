{{-- Tailwind pattern — reusable for create & edit --}}
@csrf
@isset($galeri) @method('PUT') @endisset

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        Mohon periksa kembali form di bawah
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Foto @if(!isset($galeri))<span class="text-red-500">*</span>@endif
        </label>
        @if(isset($galeri) && $galeri->foto)
            <img id="foto-preview" src="{{ asset('storage/' . $galeri->foto) }}" class="w-full max-h-48 object-cover rounded-xl mb-3">
        @else
            <img id="foto-preview" src="" class="w-full max-h-48 object-cover rounded-xl mb-3 hidden">
        @endif
        <input type="file" name="foto" id="foto-input" accept="image/*"
               class="w-full px-3 py-2 border @error('foto') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        <p class="text-xs text-gray-500 mt-1">Format: jpg, jpeg, png, webp. Maks 2MB.</p>
        <x-form.error name="foto" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="judul" value="{{ old('judul', (isset($galeri) ? $galeri->judul : '')) }}"
               class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Judul foto">
        <x-form.error name="judul" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', (isset($galeri) ? $galeri->kategori : '')) }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Kegiatan, Wisuda">
        <x-form.error name="kategori" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3"
                  class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                  placeholder="Keterangan singkat (opsional)">{{ old('deskripsi', (isset($galeri) ? $galeri->deskripsi : '')) }}</textarea>
        <x-form.error name="deskripsi" />
    </div>

    <div class="flex items-center pt-2">
        <x-admin.form-toggle 
            name="is_active" 
            label="Tampilkan di Frontend" 
            description="Foto dapat dilihat pengunjung di halaman galeri (urutan diatur melalui drag-and-drop di daftar)" 
            :checked="(bool)old('is_active', isset($galeri) ? $galeri->is_active : true)" 
        />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($galeri) Update Galeri @else Simpan Galeri @endisset
    </button>
    <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('foto-input').addEventListener('change', function() {
    const preview = document.getElementById('foto-preview');
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.classList.remove('hidden'); }
});
</script>
@endpush
