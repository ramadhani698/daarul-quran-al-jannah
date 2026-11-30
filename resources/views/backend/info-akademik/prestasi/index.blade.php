@extends('backend.layouts')

@section('title', 'Prestasi')

@section('content')

<x-admin.page-header 
    title="Prestasi" 
    subtitle="Kelola data prestasi santri dan pesantren"
    :createRoute="route('admin.info-akademik.prestasi.create')"
    createLabel="Tambah Prestasi"
/>

@if($prestasis->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deskripsi</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($prestasis as $prestasi)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $prestasi->judul }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($prestasi->deskripsi, 80) }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.info-akademik.prestasi.edit', $prestasi) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Prestasi: {{ $prestasi->judul }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.info-akademik.prestasi.destroy', $prestasi) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus prestasi ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Prestasi: {{ $prestasi->judul }}">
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
            icon="trophy" 
            title="Belum ada data prestasi" 
            description="Tambahkan data prestasi pertama santri dan pesantren"
            :createRoute="route('admin.info-akademik.prestasi.create')" 
            createLabel="Tambah Prestasi" 
        />
    </div>
@endif

@endsection
