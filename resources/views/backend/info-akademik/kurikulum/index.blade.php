@extends('backend.layouts')
@section('title', 'Kurikulum')
@section('content')

<x-admin.page-header 
    title="Kurikulum" 
    description="Kelola data kurikulum pesantren"
    :createRoute="route('admin.info-akademik.kurikulum.create')"
    createLabel="Tambah Kurikulum"
/>

@if($items->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Tipe</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Urutan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($items as $item)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $item->judul }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="primary">{{ $item->tipe }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $item->urutan }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.info-akademik.kurikulum.edit', $item) }}" 
                       class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Kurikulum: {{ $item->judul }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.info-akademik.kurikulum.destroy', $item) }}" method="POST" class="inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin menghapus kurikulum ini?')" 
                                class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Kurikulum: {{ $item->judul }}">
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
            icon="book" 
            title="Belum ada data kurikulum" 
            :createRoute="route('admin.info-akademik.kurikulum.create')" 
            createLabel="Tambah Kurikulum" 
        />
    </div>
@endif
@endsection
