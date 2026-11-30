{{--
    Komponen Header Halaman Admin
    
    @props
    - string $title : Judul utama halaman (wajib)
    - string|null $subtitle : Penjelasan singkat atau subteks di bawah judul
    - string|null $description : Alias untuk subtitle (kompatibilitas backward)
    - string|null $createRoute : URL tujuan tombol aksi tambah cepat
    - string $createLabel : Teks label tombol aksi tambah cepat (default: 'Tambah Data')
    - string $createIcon : Nama ikon Lucide untuk tombol aksi (default: 'plus')
    
    @slots
    - $actions : Slot kustom untuk menampung tombol aksi majemuk atau filter tambahan
--}}
@props([
    'title',
    'subtitle' => null,
    'description' => null,
    'createRoute' => null,
    'createLabel' => 'Tambah Data',
    'createIcon' => 'plus',
])

@php
    $subtext = $subtitle;
    if (! $subtext && $description) {
        $subtext = $description;
    }
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-5 border-b border-gray-100">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
        @if($subtext)
            <p class="text-sm text-gray-500 mt-1">{{ $subtext }}</p>
        @endif
    </div>
    
    @if(isset($actions))
        <div class="flex items-center gap-3">
            {{ $actions }}
        </div>
    @elseif($createRoute)
        @php
            $iconComponent = 'lucide-' . $createIcon;
        @endphp
        <a href="{{ $createRoute }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-base font-medium transition-colors">
            <x-dynamic-component :component="$iconComponent" class="w-5 h-5" />
            <span>{{ $createLabel }}</span>
        </a>
    @endif
</div>
