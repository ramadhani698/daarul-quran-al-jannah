@extends('backend.layouts')

@section('title', 'Karakter Santri')

@section('content')

<x-admin.page-header 
    title="Karakter Santri" 
    description="Kelola section karakter santri dan carousel"
/>

{{-- Section Info --}}
<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Section Info</h2>
            <p class="text-sm text-gray-500 mt-0.5">Informasi umum section karakter santri</p>
        </div>
        @if($section)
            <a href="{{ route('admin.character-section.edit', $section) }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-pencil class="w-4 h-4" />
                Edit Section
            </a>
        @else
            <a href="{{ route('admin.character-section.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Buat Section
            </a>
        @endif
    </div>
    @if($section)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Judul</p>
                <p class="text-sm text-gray-700">{{ $section->judul }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Deskripsi</p>
                <p class="text-sm text-gray-700">{{ Str::limit($section->deskripsi, 100) }}</p>
            </div>
        </div>
    @else
        <p class="text-sm text-gray-400">Section belum dibuat. Klik tombol "Buat Section" untuk memulai.</p>
    @endif
</div>

{{-- Carousel Items --}}
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Carousel Items</h2>
            <p class="text-sm text-gray-500 mt-0.5">Gambar carousel karakter santri</p>
        </div>
        <a href="{{ route('admin.character-carousel.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
            <x-lucide-plus class="w-4 h-4" />
            Tambah Carousel
        </a>
    </div>

    @if($carousels->count() > 0)
        <x-admin.table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deskripsi</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                </tr>
            </x-slot:head>

            @foreach($carousels as $carousel)
            <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    <img src="{{ asset('storage/' . $carousel->image) }}" alt="" class="w-16 h-10 object-cover rounded-lg">
                </td>
                <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $carousel->judul }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($carousel->deskripsi, 60) }}</td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.character-carousel.edit', $carousel) }}" 
                           class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                           title="Edit"
                           aria-label="Edit Carousel: {{ $carousel->judul }}">
                            <x-lucide-pencil class="w-4 h-4" />
                        </a>
                        <form action="{{ route('admin.character-carousel.destroy', $carousel) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus carousel ini?')"
                                    class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                    title="Hapus"
                                    aria-label="Hapus Carousel: {{ $carousel->judul }}">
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
                icon="image"
                title="Belum ada carousel"
                description="Tambahkan carousel pertama untuk ditampilkan di section ini"
                :createRoute="route('admin.character-carousel.create')"
                createLabel="Tambah Carousel"
            />
        </div>
    @endif
</div>

@endsection
