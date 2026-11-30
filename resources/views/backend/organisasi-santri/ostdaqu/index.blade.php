@extends('backend.layouts')

@section('title', 'OSTDAQU')

@section('content')

<x-admin.page-header 
    title="OSTDAQU" 
    subtitle="Kelola posisi dan jabatan OSTDAQU"
    :createRoute="route('admin.organisasi-santri.ostdaqu.create')"
    createLabel="Tambah Posisi"
/>

@if($positions->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jabatan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Tipe</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($positions as $pos)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $pos->nama }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $pos->jabatan }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="primary">{{ $pos->tipe }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-center">
                @if($pos->aktif)
                    <x-admin.badge variant="success">Aktif</x-admin.badge>
                @else
                    <x-admin.badge variant="neutral">Nonaktif</x-admin.badge>
                @endif
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.organisasi-santri.ostdaqu.edit', $pos) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Posisi OSTDAQU: {{ $pos->nama }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.organisasi-santri.ostdaqu.destroy', $pos) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus posisi ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Posisi OSTDAQU: {{ $pos->nama }}">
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
            icon="network" 
            title="Belum ada data OSTDAQU" 
            description="Tambahkan posisi pengurus pertama untuk OSTDAQU"
            :createRoute="route('admin.organisasi-santri.ostdaqu.create')" 
            createLabel="Tambah Posisi" 
        />
    </div>
@endif

@endsection
