@csrf
@isset($ketuaAsrama) @method('PUT') @endisset

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        Mohon periksa kembali form di bawah
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Asrama <span class="text-red-500">*</span></label>
        <input type="text" name="nama_asrama" value="{{ old('nama_asrama', (isset($ketuaAsrama) ? $ketuaAsrama->nama_asrama : '')) }}"
               class="w-full px-3 py-2 border @error('nama_asrama') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Asrama Abu Bakar">
        <x-form.error name="nama_asrama" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ketua <span class="text-red-500">*</span></label>
        <input type="text" name="nama_ketua" value="{{ old('nama_ketua', (isset($ketuaAsrama) ? $ketuaAsrama->nama_ketua : '')) }}"
               class="w-full px-3 py-2 border @error('nama_ketua') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Nama santri yang menjabat">
        <x-form.error name="nama_ketua" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Lucide icon name)</label>
        <input type="text" name="icon" value="{{ old('icon', (isset($ketuaAsrama) ? $ketuaAsrama->icon : \App\Constants\OrganisasiConstants::DEFAULT_ICON_ASRAMA)) }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: building-2">
        <x-form.error name="icon" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
        <input type="number" name="urutan" min="0" value="{{ old('urutan', (isset($ketuaAsrama) ? $ketuaAsrama->urutan : 0)) }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
        <x-form.error name="urutan" />
    </div>
    <div class="flex items-center gap-3">
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="aktif" value="1" class="sr-only peer"
                   {{ old('aktif', (isset($ketuaAsrama) ? $ketuaAsrama->aktif : true)) ? 'checked' : '' }}>
            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
        </label>
        <span class="text-sm text-gray-700">Aktif</span>
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($ketuaAsrama) Update @else Simpan @endisset
    </button>
    <a href="{{ route('admin.organisasi-santri.ketua-asrama.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>
