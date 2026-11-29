{{--
    Komponen Kartu Statistik Dashboard / Mini Stats Admin
    
    @props
    - string $icon    : Nama icon Lucide (misal 'newspaper', 'user-check', 'shopping-bag')
    - string $label   : Label judul metrik statistik (misal 'Total Berita', 'Alumni Terdaftar')
    - mixed $value    : Nilai angka atau counter metrik
    - string|null $subtext : Penjelasan singkat di bawah nilai (opsional)
    - string $color   : Semantic color mapping ('default' | 'success' | 'warning' | 'danger' | 'neutral')
    - string $size    : Ukuran kartu ('md' untuk dashboard utama, 'sm' untuk mini-stats di halaman index)
--}}
@props([
    'icon' => 'activity',
    'label',
    'value',
    'subtext' => null,
    'color' => 'default',
    'size' => 'md',
])

@php
    $iconComponent = 'lucide-' . $icon;
    
    $bgClass = 'bg-primary-50';
    $textClass = 'text-primary-600';
    $iconColorClass = 'text-primary-600';
    
    if ($color === 'warning' || $color === 'amber') {
        $bgClass = 'bg-amber-50';
        $textClass = 'text-amber-500';
        $iconColorClass = 'text-amber-500';
    } elseif ($color === 'success' || $color === 'emerald' || $color === 'green') {
        $bgClass = 'bg-emerald-50';
        $textClass = 'text-emerald-600';
        $iconColorClass = 'text-emerald-600';
    } elseif ($color === 'danger' || $color === 'red') {
        $bgClass = 'bg-red-50';
        $textClass = 'text-red-600';
        $iconColorClass = 'text-red-600';
    } elseif ($color === 'neutral' || $color === 'gray') {
        $bgClass = 'bg-gray-50';
        $textClass = 'text-gray-800';
        $iconColorClass = 'text-gray-400';
    }
@endphp

@if($size === 'sm')
    <div class="rounded-xl border border-gray-100 bg-white p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">{{ $label }}</p>
                <p class="text-2xl font-bold {{ $textClass }} mt-1">{{ $value }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg {{ $bgClass }} flex items-center justify-center">
                <x-dynamic-component :component="$iconComponent" class="w-5 h-5 {{ $iconColorClass }}" />
            </div>
        </div>
    </div>
@else
    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-semibold text-gray-400 uppercase tracking-wide">{{ $label }}</span>
            <div class="w-11 h-11 rounded-xl {{ $bgClass }} flex items-center justify-center">
                <x-dynamic-component :component="$iconComponent" class="w-6 h-6 {{ $iconColorClass }}" />
            </div>
        </div>
        <p class="text-5xl font-bold {{ $textClass }}">{{ $value }}</p>
        @if($subtext)
            <p class="text-sm text-gray-500 mt-2">{{ $subtext }}</p>
        @endif
    </div>
@endif
