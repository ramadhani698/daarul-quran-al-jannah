@csrf
@if(isset($ostdaqu)) @method('PUT') @endisset

@php
$daftarJabatan = config('organisasi.jabatan', []);
$selectedJabatan = old('jabatan', (isset($ostdaqu) ? $ostdaqu->jabatan : ''));
@endphp

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
        Mohon periksa kembali form di bawah
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
        <select name="jabatan" id="jabatan"
                class="w-full px-3 py-2 border @error('jabatan') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
            <option value="" disabled {{ $selectedJabatan === '' ? 'selected' : '' }}>-- Pilih Jabatan --</option>
            @foreach($daftarJabatan as $namaJabatan => $data)
                <option value="{{ $namaJabatan }}" data-icon="{{ $data['icon'] }}" data-tipe="{{ $data['tipe'] }}"
                        {{ $selectedJabatan === $namaJabatan ? 'selected' : '' }}>
                    {{ $namaJabatan }} ({{ $data['icon'] }})
                </option>
            @endforeach
        </select>
        <x-form.error name="jabatan" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="nama" id="nama" value="{{ old('nama', (isset($ostdaqu) ? $ostdaqu->nama : '')) }}"
               class="w-full px-3 py-2 border @error('nama') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Nama santri yang menjabat">
        <x-form.error name="nama" />
    </div>

    <div class="flex items-center gap-3">
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="aktif" value="1" class="sr-only peer"
                   {{ old('aktif', (isset($ostdaqu) ? $ostdaqu->aktif : true)) ? 'checked' : '' }}>
            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
        </label>
        <span class="text-sm text-gray-700">Aktif</span>
    </div>
</div>

{{-- Hidden fields auto-filled by JS --}}
<input type="hidden" name="icon" id="icon" value="{{ old('icon', (isset($ostdaqu) ? $ostdaqu->icon : \App\Constants\OrganisasiConstants::DEFAULT_ICON_OSTDAQU)) }}">
<input type="hidden" name="tipe" id="tipe" value="{{ old('tipe', (isset($ostdaqu) ? $ostdaqu->tipe : \App\Constants\OrganisasiConstants::TIPE_ANGGOTA)) }}">

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($ostdaqu) Update @else Simpan @endisset
    </button>
    <a href="{{ route('admin.organisasi-santri.ostdaqu.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
const jabatanMap = @json(config('organisasi.jabatan', []));
document.getElementById('jabatan').addEventListener('change', function() {
    const selected = this.value;
    if (jabatanMap[selected]) {
        document.getElementById('icon').value = jabatanMap[selected].icon;
        document.getElementById('tipe').value = jabatanMap[selected].tipe;
    }
});
</script>
@endpush
