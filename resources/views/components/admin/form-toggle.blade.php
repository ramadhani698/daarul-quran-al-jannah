{{--
    Komponen Toggle Switch untuk Formulir Create & Edit Admin
    
    @props
    - string      $name        : Atribut name checkbox input
    - string      $label       : Teks label saklar
    - bool        $checked     : Status awal tercentang (true/false)
    - string|null $description : Penjelasan tambahan di bawah label
--}}
@props([
    'name',
    'label',
    'checked' => false,
    'description' => null,
])

{{-- ponytail: clean semantic form toggle input with emerald active state --}}
<label class="flex items-start gap-3 cursor-pointer select-none">
    <div class="relative inline-flex items-center shrink-0 mt-0.5">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" 
               name="{{ $name }}" 
               id="{{ $name }}"
               value="1" 
               class="sr-only peer" 
               @checked(old($name, $checked))>
        <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
    </div>
    <div class="text-sm">
        <span class="font-medium text-gray-800">{{ $label }}</span>
        @if($description)
            <p class="text-xs text-gray-500 mt-0.5">{{ $description }}</p>
        @endif
    </div>
</label>
