{{--
    Komponen Pesan Kesalahan Validasi Form
    
    @props
    - string $name : Nama attribute/field formulir yang divalidasi (misal 'nama', 'foto', 'email')
--}}
@props(['name'])

@error($name)
    <p {{ $attributes->merge(['class' => 'text-xs text-red-600 mt-1 flex items-center gap-1']) }}>
        <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0" />
        <span>{{ $message }}</span>
    </p>
@enderror
