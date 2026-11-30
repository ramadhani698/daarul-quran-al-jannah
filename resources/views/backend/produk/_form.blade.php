{{-- Tailwind pattern — produk form --}}
@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-start gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0 mt-0.5" />
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

@csrf
@isset($produk) @method('PUT') @endisset

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', (isset($produk) ? $produk->nama : '')) }}"
               class="w-full px-3 py-2 border @error('nama') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Masukkan nama produk">
        <x-form.error name="nama" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <input type="text" name="kategori" value="{{ old('kategori', (isset($produk) ? $produk->kategori : '')) }}"
               class="w-full px-3 py-2 border @error('kategori') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Makanan, Merchandise, Buku">
        <x-form.error name="kategori" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
        <textarea name="deskripsi" rows="3"
                  class="w-full px-3 py-2 border @error('deskripsi') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                  placeholder="Keterangan singkat produk">{{ old('deskripsi', (isset($produk) ? $produk->deskripsi : '')) }}</textarea>
        <x-form.error name="deskripsi" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Harga <span class="text-red-500">*</span></label>
        <div class="flex items-center gap-2">
            <span class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-500">Rp</span>
            <input type="text" name="harga" id="harga-input" inputmode="numeric" autocomplete="off"
                   class="flex-1 px-3 py-2 border @error('harga') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                   value="{{ old('harga', isset($produk) ? number_format($produk->harga, 0, ',', '.') : '') }}"
                   placeholder="0">
        </div>
        <x-form.error name="harga" />
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Badge <span class="text-gray-500 font-normal">(opsional)</span></label>
        <input type="text" name="badge" value="{{ old('badge', (isset($produk) ? $produk->badge : '')) }}"
               class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
               placeholder="Contoh: Best Seller, Baru, Promo">
        <x-form.error name="badge" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Gambar @if(!isset($produk))<span class="text-red-500">*</span>@endif
        </label>
        @if(isset($produk) && $produk->gambar)
            <img id="gambar-preview" src="{{ asset('storage/' . $produk->gambar) }}" class="w-full max-h-48 object-cover rounded-xl mb-2">
        @else
            <img id="gambar-preview" src="" class="w-full max-h-48 object-cover rounded-xl mb-2 hidden">
        @endif
        <input type="file" name="gambar" id="gambar-input" accept="image/*"
               class="w-full px-3 py-2 border @error('gambar') border-red-300 @else border-gray-200 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        <p class="text-xs text-gray-500 mt-1">Format: jpg, jpeg, png, webp. Maks 10MB.</p>
        <x-form.error name="gambar" />
    </div>

    <div class="flex items-center pt-2">
        <x-admin.form-toggle 
            name="is_active" 
            label="Tampilkan di Frontend" 
            description="Produk aktif dan dapat dilihat oleh pengunjung (urutan diatur melalui drag-and-drop di daftar)" 
            :checked="(bool)old('is_active', isset($produk) ? $produk->is_active : true)" 
        />
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($produk) Update Produk @else Simpan Produk @endisset
    </button>
    <a href="{{ route('admin.produk.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('gambar-input').addEventListener('change', function() {
    const preview = document.getElementById('gambar-preview');
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.classList.remove('hidden'); }
});
// Format harga dengan separator ribuan
const hargaInput = document.getElementById('harga-input');
if (hargaInput) {
    hargaInput.addEventListener('input', function() {
        let val = this.value.replace(/\D/g, '');
        this.value = val ? parseInt(val).toLocaleString('id-ID') : '';
    });
}
</script>
@endpush
