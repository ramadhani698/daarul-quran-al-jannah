@extends('backend.layouts')
@section('title', 'Tambah Stat')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Stat</h1>
        <p class="text-sm text-gray-500 mt-0.5">Tambahkan angka statistik baru</p>
    </div>
    <a href="{{ route('admin.stats.index') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
        <x-lucide-arrow-left class="w-4 h-4" />
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form --}}
    <div class="lg:col-span-2 rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
        <form action="{{ route('admin.stats.store') }}" method="POST" id="statForm">
            @csrf
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-2 text-sm mb-6">
                    <x-lucide-alert-circle class="w-4 h-4 shrink-0" />
                    Mohon periksa kembali form di bawah
                </div>
            @endif

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas Ikon (FontAwesome) <span class="text-red-500">*</span></label>
                    <div class="flex items-center gap-2">
                        <div class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-lg w-12 text-center">
                            <i id="iconPreview" class="fas fa-star text-primary-600"></i>
                        </div>
                        <input type="text" name="icon" id="iconInput" value="{{ old('icon', 'fas fa-star') }}"
                               class="flex-1 px-3 py-2 border @error('icon') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                               placeholder="fas fa-user-graduate">
                    </div>
                    <x-form.error name="icon" />
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach(['fas fa-user-graduate','fas fa-users','fas fa-book-open','fas fa-award','fas fa-mosque','fas fa-star','fas fa-heart','fas fa-globe'] as $ic)
                            <button type="button" data-icon="{{ $ic }}" class="icon-picker w-9 h-9 rounded-lg bg-gray-50 border border-gray-200 hover:border-primary-400 hover:bg-primary-50 flex items-center justify-center text-sm transition-colors">
                                <i class="{{ $ic }}"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Angka <span class="text-red-500">*</span></label>
                    <input type="text" name="number" id="numberInput" value="{{ old('number') }}"
                           class="w-full px-3 py-2 border @error('number') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                           placeholder="1.234+">
                    <x-form.error name="number" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Label <span class="text-red-500">*</span></label>
                    <input type="text" name="label" id="labelInput" value="{{ old('label') }}"
                           class="w-full px-3 py-2 border @error('label') border-red-300 focus:ring-red-500 @else border-gray-200 focus:ring-primary-500 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                           placeholder="Santri Aktif">
                    <x-form.error name="label" />
                </div>

                <div class="pt-2">
                    <x-admin.form-toggle 
                        name="is_active" 
                        label="Aktifkan Statistik" 
                        description="Tampilkan card counter ini di homepage pengunjung (urutan diatur melalui drag-and-drop di daftar)" 
                        :checked="true" 
                    />
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
                <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                    <x-lucide-save class="w-4 h-4" />
                    Simpan
                </button>
                <a href="{{ route('admin.stats.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>

    {{-- Preview --}}
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
        <p class="text-sm font-medium text-gray-700 mb-4">Preview</p>
        <div class="rounded-xl bg-primary-50 p-4 text-center">
            <div class="text-3xl mb-2 text-primary-600"><i id="previewIcon" class="fas fa-star"></i></div>
            <div id="previewNumber" class="text-2xl font-bold text-gray-800">—</div>
            <div id="previewLabel" class="text-sm text-gray-500 mt-1">—</div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
const iconInput = document.getElementById('iconInput');
const iconPreview = document.getElementById('iconPreview');
const previewIcon = document.getElementById('previewIcon');
const previewNum = document.getElementById('previewNumber');
const previewLabel = document.getElementById('previewLabel');

function updateIcon(cls) {
    iconInput.value = cls;
    iconPreview.className = cls + ' text-primary-600';
    previewIcon.className = cls;
}
iconInput.addEventListener('input', () => {
    iconPreview.className = iconInput.value + ' text-primary-600';
    previewIcon.className = iconInput.value;
});
document.querySelectorAll('.icon-picker').forEach(btn => btn.addEventListener('click', () => updateIcon(btn.dataset.icon)));
document.getElementById('numberInput').addEventListener('input', e => previewNum.textContent = e.target.value || '—');
document.getElementById('labelInput').addEventListener('input', e => previewLabel.textContent = e.target.value || '—');
</script>
@endpush
