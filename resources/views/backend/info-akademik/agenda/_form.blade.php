@csrf
@isset($agenda) @method('PUT') @endisset

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        Mohon periksa kembali form di bawah
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="judul" value="{{ old('judul', (isset($agenda) ? $agenda->judul : '')) }}"
               class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Judul agenda">
        <x-form.error name="judul" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
        <select name="tipe" class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
            <option value="info" {{ old('tipe', (isset($agenda) ? $agenda->tipe : 'info')) === 'info' ? 'selected' : '' }}>Info</option>
            <option value="warning" {{ old('tipe', (isset($agenda) ? $agenda->tipe : '')) === 'warning' ? 'selected' : '' }}>Warning</option>
            <option value="success" {{ old('tipe', (isset($agenda) ? $agenda->tipe : '')) === 'success' ? 'selected' : '' }}>Success</option>
        </select>
        <x-form.error name="tipe" />
    </div>

    <div class="flex items-center gap-3 pt-6">
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                   {{ old('is_active', (isset($agenda) ? $agenda->is_active : true)) ? 'checked' : '' }}>
            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
        </label>
        <span class="text-sm text-gray-700">Aktif</span>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi <span class="text-red-500">*</span></label>
        <textarea name="isi" rows="5"
                  class="w-full px-3 py-2 border @error('isi') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                  placeholder="Isi agenda...">{{ old('isi', (isset($agenda) ? $agenda->isi : '')) }}</textarea>
        <x-form.error name="isi" />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($agenda) Update @else Simpan @endisset
    </button>
    <a href="{{ route('admin.info-akademik.agenda.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>
