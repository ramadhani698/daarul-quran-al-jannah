{{--
    Komponen Badge Status & Kategori Admin
    
    @props
    - string $variant : Variasi semantik warna badge ('success' | 'neutral' | 'warning' | 'danger' | 'primary' | 'brand')
--}}
@props([
    'variant' => 'neutral',
])

@php
    $variantClasses = match($variant) {
        'success' => 'bg-emerald-50 text-emerald-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'danger'  => 'bg-red-50 text-red-700',
        'primary', 'brand' => 'bg-primary-50 text-primary-700',
        default   => 'bg-gray-100 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex px-2 py-0.5 rounded-full text-xs font-medium {$variantClasses}"]) }}>
    {{ $slot }}
</span>
