{{-- Tailwind pattern — info-santri form --}}
@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-start gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0 mt-0.5" />
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

@csrf
@isset($infoSantri) @method('PUT') @endisset

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Foto @if(!isset($infoSantri))<span class="text-red-500">*</span>@endif
        </label>
        @if(isset($infoSantri) && $infoSantri->foto)
            <img id="foto-preview" src="{{ Storage::url($infoSantri->foto) }}" class="w-full max-h-40 object-cover rounded-xl mb-2">
        @else
            <img id="foto-preview" src="" class="w-full max-h-40 object-cover rounded-xl mb-2 hidden">
        @endif
        <input type="file" name="foto" id="foto-input" accept="image/*"
               {{ !isset($infoSantri) ? 'required' : '' }}
               class="w-full px-3 py-2 border @error('foto') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        <x-form.error name="foto" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <input type="text" name="kategori" value="{{ old('kategori', (isset($infoSantri) ? $infoSantri->kategori : '')) }}"
               class="w-full px-3 py-2 border @error('kategori') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Tahfidz, Akademik, Dakwah">
        <x-form.error name="kategori" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="judul" value="{{ old('judul', (isset($infoSantri) ? $infoSantri->judul : '')) }}"
               class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Juara 1 Musabaqah Tahfidz">
        <x-form.error name="judul" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
        <textarea name="deskripsi" rows="3"
                  class="w-full px-3 py-2 border @error('deskripsi') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                  placeholder="Deskripsi singkat...">{{ old('deskripsi', (isset($infoSantri) ? $infoSantri->deskripsi : '')) }}</textarea>
        <x-form.error name="deskripsi" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Santri / Tim <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', (isset($infoSantri) ? $infoSantri->nama : '')) }}"
               class="w-full px-3 py-2 border @error('nama') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
        <x-form.error name="nama" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-red-500">*</span></label>
        <input type="text" name="kelas" value="{{ old('kelas', (isset($infoSantri) ? $infoSantri->kelas : '')) }}"
               class="w-full px-3 py-2 border @error('kelas') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Kelas XII Tahfidz">
        <x-form.error name="kelas" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
        <input type="number" name="tahun" value="{{ old('tahun', isset($infoSantri) ? $infoSantri->tahun : date('Y')) }}"
               min="2000" max="{{ date('Y') + 1 }}"
               class="w-full px-3 py-2 border @error('tahun') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
        <x-form.error name="tahun" />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($infoSantri) Update Info Santri @else Simpan Info Santri @endisset
    </button>
    <a href="{{ route('admin.info-santri.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('foto-input').addEventListener('change', function() {
    const preview = document.getElementById('foto-preview');
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.classList.remove('hidden'); }
});
</script>
@endpush
