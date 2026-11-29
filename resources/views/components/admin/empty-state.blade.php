{{--
    Komponen Status Kosong (Empty State) Admin
    
    @props
    - string $icon        : Nama icon Lucide (default: 'inbox')
    - string $title       : Pesan utama ketika data kosong
    - string|null $description : Keterangan tambahan atau panduan aksi
    - string|null $createRoute : URL tombol pembuatan data pertama (opsional)
    - string $createLabel : Teks label tombol aksi (default: 'Tambah Data')
    
    @slots
    - $action : Slot kustom untuk tombol aksi alternatif
--}}
@props([
    'icon' => 'inbox',
    'title',
    'description' => null,
    'createRoute' => null,
    'createLabel' => 'Tambah Data',
])

@php
    $iconComponent = 'lucide-' . $icon;
@endphp

<div class="py-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4 border border-gray-100">
        <x-dynamic-component :component="$iconComponent" class="w-8 h-8 text-gray-400" />
    </div>
    <p class="text-gray-800 font-semibold text-lg mb-1">{{ $title }}</p>
    @if($description)
        <p class="text-sm text-gray-500 max-w-sm mx-auto mb-6">{{ $description }}</p>
    @endif
    
    @if(isset($action))
        <div>
            {{ $action }}
        </div>
    @elseif($createRoute)
        <a href="{{ $createRoute }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors shadow-sm">
            <x-lucide-plus class="w-4 h-4" />
            <span>{{ $createLabel }}</span>
        </a>
    @endif
</div>
