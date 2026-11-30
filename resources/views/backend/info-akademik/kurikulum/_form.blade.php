@csrf
@isset($kurikulum)
    @method('PUT')
@endisset

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        <span>Mohon periksa kembali form di bawah</span>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe Kolom <span class="text-red-500">*</span></label>
        <select name="tipe" id="tipe"
                class="w-full px-3 py-2 border @error('tipe') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
            <option value="">-- Pilih Tipe --</option>
            <option value="{{ \App\Constants\InfoAkademikConstants::KOLOM_KIRI }}" {{ old('tipe', (isset($kurikulum) ? $kurikulum->tipe : '')) === 'kolom_kiri' ? 'selected' : '' }}>Kolom Kiri</option>
            <option value="{{ \App\Constants\InfoAkademikConstants::KOLOM_KANAN }}" {{ old('tipe', (isset($kurikulum) ? $kurikulum->tipe : '')) === 'kolom_kanan' ? 'selected' : '' }}>Kolom Kanan</option>
        </select>
        <x-form.error name="tipe" />
    </div>

    <div>
        <label for="urutan" class="block text-sm font-medium text-gray-700 mb-1">Urutan <span class="text-red-500">*</span></label>
        <input type="number" name="urutan" id="urutan" min="1"
               class="w-full px-3 py-2 border @error('urutan') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               value="{{ old('urutan', (isset($kurikulum) ? $kurikulum->urutan : '')) }}" placeholder="cth. 1">
        <x-form.error name="urutan" />
    </div>

    <div>
        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="judul" id="judul"
               class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               value="{{ old('judul', (isset($kurikulum) ? $kurikulum->judul : '')) }}" placeholder="cth. Kurikulum Tahfidz Qur'an">
        <x-form.error name="judul" />
    </div>
</div>

{{-- Poin-poin (dynamic) --}}
<div class="mt-6" x-data="poinManager(@js(old('poin_poin', isset($kurikulum) ? $kurikulum->poin_poin : [''])))">
    <label class="block text-sm font-medium text-gray-700 mb-2">Poin-poin <span class="text-red-500">*</span></label>
    <x-form.error name="poin_poin" />
    <x-form.error name="poin_poin.*" />

    <div class="space-y-2" id="poin-wrapper">
        <template x-for="(poin, index) in poins" :key="index">
            <div class="flex items-center gap-2">
                <input type="text" name="poin_poin[]" :value="poin"
                       @input="poins[index] = $event.target.value"
                       class="flex-1 px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                       placeholder="Isi poin...">
                <button type="button" @click="remove(index)"
                        class="p-2 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors shrink-0">
                    <x-lucide-x class="w-4 h-4" />
                </button>
            </div>
        </template>
    </div>

    <button type="button" @click="add()"
            class="mt-3 flex items-center gap-2 px-3 py-2 rounded-lg border border-dashed border-gray-300 text-sm text-gray-500 hover:border-primary-400 hover:text-primary-600 transition-colors">
        <x-lucide-plus class="w-4 h-4" />
        Tambah Poin
    </button>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($kurikulum) Perbarui Data @else Simpan Data @endisset
    </button>
    <a href="{{ route('admin.info-akademik.kurikulum.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        Batal
    </a>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('poinManager', (initial) => ({
        poins: initial.length ? initial : [''],
        add() { this.poins.push(''); },
        remove(i) {
            if (this.poins.length > 1) this.poins.splice(i, 1);
            else alert('Minimal harus ada 1 poin.');
        }
    }));
});
</script>
@endpush
