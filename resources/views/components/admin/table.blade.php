{{--
    Komponen Tabel Data CRUD Admin
    
    @props
    - mixed $paginator : Instance paginator Laravel untuk merender links pagination otomatis
    - string|null $tableId : Atribut id untuk elemen <table> (opsional)
    - string|null $tbodyId : Atribut id untuk elemen <tbody> (opsional, misal untuk SortableJS)
    
    @slots
    - $filters : Slot opsional di atas tabel untuk form pencarian atau dropdown filter
    - $head    : Header tabel (kumpulan elemen <th>)
    - $slot    : Isi body tabel (kumpulan elemen <tr><td>)
    - $pagination : Slot opsional jika pagination ingin di-override secara manual
--}}
@props([
    'paginator' => null,
    'tableId' => null,
    'tbodyId' => null,
])

<div class="space-y-4">
    @if(isset($filters))
        <div class="rounded-xl border border-gray-100 bg-white p-4">
            {{ $filters }}
        </div>
    @endif

    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" @if($tableId) id="{{ $tableId }}" @endif>
                @if(isset($head))
                    <thead class="bg-gray-50 border-b border-gray-100">
                        {{ $head }}
                    </thead>
                @endif
                <tbody class="divide-y divide-gray-50" @if($tbodyId) id="{{ $tbodyId }}" @endif>
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        @if(isset($pagination))
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $pagination }}
            </div>
        @elseif($paginator && method_exists($paginator, 'hasPages') && $paginator->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
</div>
