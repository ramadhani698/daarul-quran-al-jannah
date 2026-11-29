@extends('backend.layouts')

@section('title', 'Ketua Asrama')

@section('content')

<x-admin.page-header 
    title="Ketua Asrama" 
    subtitle="Kelola data ketua asrama santri"
    :createRoute="route('admin.organisasi-santri.ketua-asrama.create')"
    createLabel="Tambah Ketua Asrama"
/>

@if($ketuaAsramas->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Ketua</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Asrama</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($ketuaAsramas as $item)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $item->nama_ketua }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $item->nama_asrama }}</td>
            <td class="px-4 py-3 text-center">
                @if($item->aktif)
                    <x-admin.badge variant="success">Aktif</x-admin.badge>
                @else
                    <x-admin.badge variant="neutral">Nonaktif</x-admin.badge>
                @endif
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.organisasi-santri.ketua-asrama.edit', $item) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Ketua Asrama: {{ $item->nama_ketua }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.organisasi-santri.ketua-asrama.destroy', $item) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus ketua asrama ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Ketua Asrama: {{ $item->nama_ketua }}">
                            <x-lucide-trash-2 class="w-4 h-4" />
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="home" 
            title="Belum ada data ketua asrama" 
            description="Tambahkan data ketua asrama pertama untuk santri"
            :createRoute="route('admin.organisasi-santri.ketua-asrama.create')" 
            createLabel="Tambah Ketua Asrama" 
        />
    </div>
@endif

@endsection
