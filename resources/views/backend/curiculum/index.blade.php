@extends('backend.layouts')

@section('title', 'Kurikulum')

@section('content')

<x-admin.page-header 
    title="Kurikulum" 
    description="Kelola section kurikulum dan item kurikulum"
/>

{{-- Section Info --}}
<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Section Info</h2>
            <p class="text-sm text-gray-500 mt-0.5">Informasi umum section kurikulum</p>
        </div>
        @if($section)
            <a href="{{ route('admin.curiculum-section.edit', $section) }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-pencil class="w-4 h-4" />
                Edit Section
            </a>
        @else
            <a href="{{ route('admin.curiculum-section.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Buat Section
            </a>
        @endif
    </div>
    @if($section)
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Judul</p>
                <p class="text-sm text-gray-700">{{ $section->title }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Intro</p>
                <p class="text-sm text-gray-700">{{ Str::limit($section->intro, 100) }}</p>
            </div>
        </div>
    @else
        <p class="text-sm text-gray-400">Section belum dibuat. Klik tombol "Buat Section" untuk memulai.</p>
    @endif
</div>

{{-- Items --}}
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Item Kurikulum</h2>
            <p class="text-sm text-gray-500 mt-0.5">Daftar item kurikulum</p>
        </div>
        <a href="{{ route('admin.curiculum-item.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
            <x-lucide-plus class="w-4 h-4" />
            Tambah Item
        </a>
    </div>

    @if($items->count() > 0)
        <x-admin.table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-20">Icon</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Urutan</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                </tr>
            </x-slot:head>

            @foreach($items as $item)
            <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">
                    <i class="{{ $item->icon }}"></i>
                </td>
                <td class="px-4 py-3">
                    <p class="text-sm font-medium text-gray-700">{{ $item->title }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ Str::limit($item->description, 90) }}</p>
                </td>
                <td class="px-4 py-3 text-center">
                    <x-admin.badge variant="neutral">{{ $item->order }}</x-admin.badge>
                </td>
                <td class="px-4 py-3 text-center">
                    <x-admin.badge variant="{{ $item->is_active ? 'success' : 'neutral' }}">
                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-admin.badge>
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.curiculum-item.edit', $item) }}" 
                           class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                           title="Edit"
                           aria-label="Edit Item Kurikulum: {{ $item->title }}">
                            <x-lucide-pencil class="w-4 h-4" />
                        </a>
                        <form action="{{ route('admin.curiculum-item.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus item ini?')"
                                    class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                    title="Hapus"
                                    aria-label="Hapus Item Kurikulum: {{ $item->title }}">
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
                icon="book-open"
                title="Belum ada item kurikulum"
                description="Tambahkan item pertama untuk ditampilkan di section ini"
                :createRoute="route('admin.curiculum-item.create')"
                createLabel="Tambah Item"
            />
        </div>
    @endif
</div>

@endsection
