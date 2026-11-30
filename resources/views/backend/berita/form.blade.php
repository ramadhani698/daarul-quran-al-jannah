{{-- Tailwind pattern — reusable for create & edit --}}
@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-start gap-2 text-sm mb-6">
        <x-lucide-alert-circle class="w-4 h-4 shrink-0 mt-0.5" />
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf
@isset($berita) @method('PUT') @endisset

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Kolom kiri (konten utama) --}}
    <div class="lg:col-span-2 space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" id="judul" name="judul"
                   class="w-full px-3 py-2 border @error('judul') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                   value="{{ old('judul', (isset($berita) ? $berita->judul : '')) }}"
                   placeholder="Masukkan judul berita">
            <x-form.error name="judul" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Ringkasan <span class="text-red-500">*</span>
                <span class="text-gray-500 font-normal">(tampil di halaman utama)</span>
            </label>
            <textarea id="excerpt" name="excerpt" rows="3"
                      class="w-full px-3 py-2 border @error('excerpt') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                      placeholder="Tulis ringkasan singkat...">{{ old('excerpt', (isset($berita) ? $berita->excerpt : '')) }}</textarea>
            <x-form.error name="excerpt" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Konten Lengkap
                <span class="text-gray-500 font-normal">(opsional)</span>
            </label>
            <textarea id="konten" name="konten" rows="10"
                      class="w-full px-3 py-2 border border-gray-200 focus:ring-primary-500 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                      placeholder="Tulis isi lengkap berita...">{{ old('konten', (isset($berita) ? $berita->konten : '')) }}</textarea>
            <x-form.error name="konten" />
        </div>
    </div>

    {{-- Kolom kanan (meta) --}}
    <div class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
            @if(isset($berita) && $berita->gambar)
                <img id="gambar-preview" src="{{ asset('storage/' . $berita->gambar) }}" class="w-full max-h-40 object-cover rounded-xl mb-2">
            @else
                <img id="gambar-preview" src="" class="w-full max-h-40 object-cover rounded-xl mb-2 hidden">
            @endif
            <input type="file" name="gambar" id="gambar-input" accept="image/*"
                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            <p class="text-xs text-gray-500 mt-1">Maks 2MB</p>
            <x-form.error name="gambar" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publish <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_publish"
                   class="w-full px-3 py-2 border @error('tanggal_publish') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                   value="{{ old('tanggal_publish', isset($berita) ? $berita->tanggal_publish->format('Y-m-d') : now()->format('Y-m-d')) }}">
            <x-form.error name="tanggal_publish" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status"
                    class="w-full px-3 py-2 border @error('status') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent">
                <option value="terbit" {{ old('status', (isset($berita) ? $berita->status : '')) === 'terbit' ? 'selected' : '' }}>Terbit</option>
                <option value="draf" {{ old('status', (isset($berita) ? $berita->status : '')) === 'draf' ? 'selected' : '' }}>Draf</option>
            </select>
            <x-form.error name="status" />
        </div>
    </div>
</div>

<div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
    <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
        <x-lucide-save class="w-4 h-4" />
        @isset($berita) Update Berita @else Simpan Berita @endisset
    </button>
    <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
</div>

@push('scripts')
<script>
document.getElementById('gambar-input').addEventListener('change', function() {
    const preview = document.getElementById('gambar-preview');
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.classList.remove('hidden'); }
});
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#konten'), {
    toolbar: ['heading','|','bold','italic','underline','|','bulletedList','numberedList','|','blockQuote','link','|','undo','redo'],
    language: 'id',
}).catch(console.error);
</script>
@endpush
