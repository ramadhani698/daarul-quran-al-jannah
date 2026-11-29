@extends('backend.layouts')

@section('title', 'Data Benefit')

@section('content')

<x-admin.page-header 
    title="Data Benefit" 
    subtitle="Kelola keunggulan pesantren"
    :createRoute="route('admin.benefit.create')"
    createLabel="Tambah Benefit"
/>

@if($items->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deskripsi</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($items as $benefit)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm text-gray-700 font-medium">{{ $benefit->judul }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($benefit->deskripsi, 80) }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.benefit.edit', $benefit->id) }}" 
                       class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Benefit: {{ $benefit->judul }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.benefit.destroy', $benefit->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin menghapus benefit ini?')"
                                class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Benefit: {{ $benefit->judul }}">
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
            icon="star"
            title="Belum ada data benefit"
            description="Tambahkan benefit pertama untuk menampilkan keunggulan pesantren"
            :createRoute="route('admin.benefit.create')"
            createLabel="Tambah Benefit"
        />
    </div>
@endif

{{-- Gambar Benefit Section --}}
<div class="mt-6 rounded-2xl border border-gray-100 shadow-sm bg-white p-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Gambar Benefit</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola galeri gambar benefit</p>
        </div>
        <a href="{{ route('admin.benefit-image.manage') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
            <x-lucide-images class="w-4 h-4" />
            Kelola Gambar
        </a>
    </div>
</div>

@endsection
