@extends('backend.layouts')

@section('title', 'Ekstrakurikuler')

@section('content')

<x-admin.page-header 
    title="Ekstrakurikuler" 
    subtitle="Kelola kegiatan ekstrakurikuler pesantren"
    :createRoute="route('admin.extracurriculars.create')"
    createLabel="Tambah Ekstrakurikuler"
/>

@if($extracurriculars->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-40">Kategori</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($extracurriculars as $ekskul)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $ekskul->judul }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $ekskul->category ? $ekskul->category->nama : '-' }}</td>
            <td class="px-4 py-3 text-center">
                @if($ekskul->is_active)
                    <x-admin.badge variant="success">Aktif</x-admin.badge>
                @else
                    <x-admin.badge variant="neutral">Nonaktif</x-admin.badge>
                @endif
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.extracurriculars.edit', $ekskul) }}" 
                       class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Ekstrakurikuler: {{ $ekskul->judul }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.extracurriculars.destroy', $ekskul) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin menghapus ekstrakurikuler ini?')"
                                class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Ekstrakurikuler: {{ $ekskul->judul }}">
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
            icon="activity"
            title="Belum ada ekstrakurikuler"
            description="Tambahkan ekstrakurikuler pertama untuk ditampilkan di website"
            :createRoute="route('admin.extracurriculars.create')"
            createLabel="Tambah Ekstrakurikuler"
        />
    </div>
@endif

@endsection
