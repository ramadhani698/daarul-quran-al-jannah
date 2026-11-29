{{--
    Komponen Dropdown Aksi Titik 3 (Kebab Menu) untuk Tabel Admin
    
    @props
    - string|null $editUrl      : URL untuk aksi edit
    - string|null $deleteUrl    : URL untuk aksi hapus (mengirim request DELETE via form)
    - string|null $viewUrl      : URL untuk aksi lihat / pratinjau (opsional)
    - string      $deleteMessage: Teks pesan konfirmasi sebelum hapus
    - string|null $itemName     : Nama item untuk label aksesibilitas
--}}
@props([
    'editUrl' => null,
    'deleteUrl' => null,
    'viewUrl' => null,
    'deleteMessage' => 'Yakin ingin menghapus data ini?',
    'itemName' => null,
])

{{-- ponytail: accessible alpine-powered kebab dropdown menu --}}
<div class="relative inline-block text-left" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <button type="button" 
            @click="open = !open" 
            class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500/20"
            aria-label="Menu Aksi {{ $itemName ?? '' }}"
            :aria-expanded="open.toString()">
        <x-lucide-more-vertical class="w-4 h-4" />
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 z-30 mt-1 w-36 origin-top-right rounded-xl bg-white p-1 shadow-lg ring-1 ring-black/5 focus:outline-none text-left"
         style="display: none;">
         
        @if($viewUrl)
            <a href="{{ $viewUrl }}" 
               class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                <x-lucide-eye class="w-3.5 h-3.5 text-gray-400" />
                <span>Lihat</span>
            </a>
        @endif

        @if($editUrl)
            <a href="{{ $editUrl }}" 
               class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                <x-lucide-pencil class="w-3.5 h-3.5 text-gray-400" />
                <span>Edit</span>
            </a>
        @endif

        {{ $slot }}

        @if($deleteUrl)
            @if($editUrl || $viewUrl || $slot->isNotEmpty())
                <div class="my-1 border-t border-gray-100"></div>
            @endif
            <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirm('{{ $deleteMessage }}')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full flex items-center gap-2 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors text-left">
                    <x-lucide-trash-2 class="w-3.5 h-3.5 text-red-500" />
                    <span>Hapus</span>
                </button>
            </form>
        @endif
    </div>
</div>
