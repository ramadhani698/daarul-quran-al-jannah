{{--
    Komponen Saklar Toggle Status On/Off Interaktif (AJAX)
    
    @props
    - bool        $active   : Kondisi status awal (true = aktif/on, false = nonaktif/off)
    - string|null $url      : URL endpoint POST/PATCH untuk toggle status
    - bool        $disabled : Disable interaksi saklar
    - string      $label    : Deskripsi aksesibilitas untuk screen reader
--}}
@props([
    'active' => false,
    'url' => null,
    'disabled' => false,
    'label' => 'Status aktif/nonaktif',
])

{{-- ponytail: clean Alpine data component call, zero inline script leakage --}}
<div x-data="toggleSwitch({{ $active ? 'true' : 'false' }}, '{{ $url }}', {{ $disabled ? 'true' : 'false' }})" 
     class="inline-flex items-center justify-center">
    
    <button type="button" 
            @click="toggle()" 
            :disabled="loading || {{ $disabled ? 'true' : 'false' }}"
            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            :class="active ? 'bg-emerald-500' : 'bg-gray-200'"
            role="switch" 
            :aria-checked="active.toString()"
            aria-label="{{ $label }}">
        <span class="sr-only">{{ $label }}</span>
        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
              :class="active ? 'translate-x-5' : 'translate-x-0'"></span>
    </button>
</div>
