@csrf
@isset($evaluasi) @method('PUT') @endisset

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        Mohon periksa kembali form di bawah
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kolom <span class="text-red-500">*</span></label>
        <select name="tipe" class="w-full px-3 py-2 border @error('tipe') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
            <option value="">-- Pilih Tipe --</option>
            <option value="kolom_kiri" {{ old('tipe', (isset($evaluasi) ? $evaluasi->tipe : '')) === 'kolom_kiri' ? 'selected' : '' }}>Kolom Kiri</option>
            <option value="kolom_kanan" {{ old('tipe', (isset($evaluasi) ? $evaluasi->tipe : '')) === 'kolom_kanan' ? 'selected' : '' }}>Kolom Kanan</option>
        </select>
        <x-form.error name="tipe" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan <span class="text-red-500">*</span></label>
        <input type="number" name="urutan" min="1" value="{{ old('urutan', (isset($evaluasi) ? $evaluasi->urutan : '')) }}"
               class="w-full px-3 py-2 border @error('urutan') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
        <x-form.error name="urutan" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="judul" value="{{ old('judul', (isset($evaluasi) ? $evaluasi->judul : '')) }}"
               class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="cth. Evaluasi Tahfidz">
        <x-form.error name="judul" />
    </div>

    <div class="md:col-span-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
        <textarea name="deskripsi" rows="5"
                  class="w-full px-3 py-2 border @error('deskripsi') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">{{ old('deskripsi', (isset($evaluasi) ? $evaluasi->deskripsi : '')) }}</textarea>
        <x-form.error name="deskripsi" />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($evaluasi) Update @else Simpan @endisset
    </button>
    <a href="{{ route('admin.info-akademik.evaluasi.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>
