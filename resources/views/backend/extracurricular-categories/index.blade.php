@extends('backend.layouts')

@section('title', 'Kategori Ekstrakurikuler')

@section('content')

<x-admin.page-header 
    title="Kategori Ekstrakurikuler" 
    subtitle="Kelola kategori ekstrakurikuler"
    :createRoute="route('admin.extracurricular-categories.create')"
    createLabel="Tambah Kategori"
/>

@if($categories->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Slug</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Urutan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($categories as $category)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $category->nama }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $category->slug }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="neutral">{{ $category->urutan }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.extracurricular-categories.edit', $category) }}" 
                       class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Kategori: {{ $category->nama }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.extracurricular-categories.destroy', $category) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Kategori: {{ $category->nama }}">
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
            icon="folder"
            title="Belum ada kategori ekstrakurikuler"
            description="Tambahkan kategori pertama untuk mengelompokkan ekstrakurikuler"
            :createRoute="route('admin.extracurricular-categories.create')"
            createLabel="Tambah Kategori"
        />
    </div>
@endif

@endsection
