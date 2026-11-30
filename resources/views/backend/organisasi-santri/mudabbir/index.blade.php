@extends('backend.layouts')
@section('title', 'Mudabbir')
@section('content')

<x-admin.page-header 
    title="Mudabbir" 
    description="Kelola data mudabbir per kamar"
    :createRoute="route('admin.organisasi-santri.mudabbir.create')"
    createLabel="Tambah Mudabbir"
/>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
    @if($mudabbirs->count() > 0)
        @foreach($mudabbirs as $kamar => $items)
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Kamar: {{ $kamar }}</p>
        </div>
        @foreach($items as $mudabbir)
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-50 hover:bg-gray-50/50">
            <div>
                <p class="text-sm font-medium text-gray-700">{{ $mudabbir->nama }}</p>
                @if($mudabbir->aktif)
                    <x-admin.badge variant="success">Aktif</x-admin.badge>
                @else
                    <x-admin.badge variant="neutral">Nonaktif</x-admin.badge>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.organisasi-santri.mudabbir.edit', $mudabbir) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Mudabbir: {{ $mudabbir->nama }}">
                    <x-lucide-pencil class="w-4 h-4" />
                </a>
                <form action="{{ route('admin.organisasi-santri.mudabbir.destroy', $mudabbir) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus mudabbir ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Mudabbir: {{ $mudabbir->nama }}">
                        <x-lucide-trash-2 class="w-4 h-4" />
                    </button>
                </form>
            </div>
        </div>
        @endforeach
        @endforeach
    @else
        <x-admin.empty-state icon="users" title="Belum ada data mudabbir" :createRoute="route('admin.organisasi-santri.mudabbir.create')" createLabel="Tambah Mudabbir" />
    @endif
</div>
@endsection
