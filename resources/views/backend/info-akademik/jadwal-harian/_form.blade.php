{{-- 
FORM PATTERN - Tailwind Emerald Consistent
===============================================
Structure:
- Card wrapper: rounded-2xl border border-gray-100 shadow-sm bg-white p-6
- Form grid: grid grid-cols-1 md:grid-cols-2 gap-6
- Label: block text-sm font-medium text-gray-700 mb-1
- Input: w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
- Error state: border-red-300 focus:ring-red-500
- Error message: text-xs text-red-600 mt-1
- Submit button: bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium
- Cancel button: border border-gray-200 text-gray-700 px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50
- Alert error: bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm

Reusable for all 16 forms. Copy this pattern to:
- Info Akademik: kurikulum, evaluasi, prestasi, agenda
- Organisasi Santri: ostdaqu, mudabbir, ketua-kelas, ketua-asrama
--}}

@csrf
@if (isset($jadwalHarian))
    @method('PUT')
@endif

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        <span>Mohon periksa kembali form di bawah</span>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
        <input
            type="time"
            name="jam_mulai"
            id="jam_mulai"
            class="w-full px-3 py-2 border @error('jam_mulai') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
            value="{{ old('jam_mulai', (isset($jadwalHarian) ? $jadwalHarian->jam_mulai : '')) }}"
            required
        >
        <x-form.error name="jam_mulai" />
    </div>

    <div>
        <label for="jam_selesai" class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
        <input
            type="time"
            name="jam_selesai"
            id="jam_selesai"
            class="w-full px-3 py-2 border @error('jam_selesai') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
            value="{{ old('jam_selesai', (isset($jadwalHarian) ? $jadwalHarian->jam_selesai : '')) }}"
            required
        >
        <x-form.error name="jam_selesai" />
    </div>

    <div class="md:col-span-2">
        <label for="kegiatan" class="block text-sm font-medium text-gray-700 mb-1">Kegiatan <span class="text-red-500">*</span></label>
        <input
            type="text"
            name="kegiatan"
            id="kegiatan"
            class="w-full px-3 py-2 border @error('kegiatan') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
            value="{{ old('kegiatan', (isset($jadwalHarian) ? $jadwalHarian->kegiatan : '')) }}"
            placeholder="cth. Shalat Subuh Berjamaah"
            required
        >
        <x-form.error name="kegiatan" />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        {{ isset($jadwalHarian) ? 'Perbarui Data' : 'Simpan Data' }}
    </button>
    <a href="{{ route('admin.info-akademik.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        Batal
    </a>
</div>
