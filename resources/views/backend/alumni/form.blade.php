{{-- Tailwind pattern — alumni form --}}
@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-start gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0 mt-0.5" />
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

@csrf
@isset($alumni) @method('PUT') @endisset

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Alumni <span class="text-red-500">*</span></label>
        <select name="tipe" class="w-full px-3 py-2 border @error('tipe') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
            <option value="">-- Pilih Tipe --</option>
            <option value="sebaran" {{ old('tipe', isset($alumni) ? $alumni->tipe : '') === 'sebaran' ? 'selected' : '' }}>Sebaran Alumni</option>
            <option value="kiprah" {{ old('tipe', isset($alumni) ? $alumni->tipe : '') === 'kiprah' ? 'selected' : '' }}>Kiprah Alumni</option>
        </select>
        <x-form.error name="tipe" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alumni <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', isset($alumni) ? $alumni->nama : '') }}"
               class="w-full px-3 py-2 border @error('nama') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Nama lengkap alumni">
        <x-form.error name="nama" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus <span class="text-red-500">*</span></label>
        <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', isset($alumni) ? $alumni->tahun_lulus : date('Y')) }}"
               class="w-full px-3 py-2 border @error('tahun_lulus') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
        <x-form.error name="tahun_lulus" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Hafalan (Juz) <span class="text-red-500">*</span></label>
        <input type="number" name="hafalan_juz" min="1" max="30" value="{{ old('hafalan_juz', isset($alumni) ? $alumni->hafalan_juz : '') }}"
               class="w-full px-3 py-2 border @error('hafalan_juz') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="1 - 30">
        <x-form.error name="hafalan_juz" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Profesi / Kampus</label>
        <input type="text" name="profesi_atau_kampus" value="{{ old('profesi_atau_kampus', isset($alumni) ? $alumni->profesi_atau_kampus : '') }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Dokter, Universitas Al-Azhar">
        <x-form.error name="profesi_atau_kampus" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Badge <span class="text-gray-500 font-normal">(opsional)</span></label>
        <input type="text" name="badge" value="{{ old('badge', isset($alumni) ? $alumni->badge : '') }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Hafidz 30 Juz">
        <x-form.error name="badge" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3"
                  class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                  placeholder="Cerita singkat tentang alumni">{{ old('deskripsi', isset($alumni) ? $alumni->deskripsi : '') }}</textarea>
        <x-form.error name="deskripsi" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
        @if(isset($alumni) && $alumni->foto)
            <img id="foto-preview" src="{{ $alumni->foto_url }}" class="w-full max-h-40 object-cover rounded-xl mb-2">
        @else
            <img id="foto-preview" src="" class="w-full max-h-40 object-cover rounded-xl mb-2 hidden">
        @endif
        <input type="file" name="foto" id="foto-input" accept="image/*"
               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        <x-form.error name="foto" />
    </div>

    <div class="flex items-center pt-2">
        <x-admin.form-toggle 
            name="is_active" 
            label="Tampilkan di Frontend" 
            description="Publikasikan profil alumni ini di website" 
            :checked="(bool)old('is_active', isset($alumni) ? $alumni->is_active : true)" 
        />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($alumni) Update Alumni @else Simpan Alumni @endisset
    </button>
    <a href="{{ route('admin.alumni.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('foto-input').addEventListener('change', function() {
    const preview = document.getElementById('foto-preview');
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.classList.remove('hidden'); }
});
</script>
@endpush
