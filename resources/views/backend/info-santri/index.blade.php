@extends('backend.layouts')

@section('title', 'Info Santri')

@section('content')

<x-admin.page-header 
    title="Info Santri" 
    subtitle="Kelola informasi dan prestasi santri"
    :createRoute="route('admin.info-santri.create')"
    createLabel="Tambah Info Santri"
/>

@if($infoSantri->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Foto</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Santri</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Kelas</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Tahun</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($infoSantri as $info)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3">
                @if($info->foto)
                    <img src="{{ asset('storage/' . $info->foto) }}" alt="" class="w-16 h-10 object-cover rounded-lg">
                @else
                    <div class="w-16 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                        <x-lucide-image class="w-4 h-4 text-gray-300" />
                    </div>
                @endif
            </td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $info->judul }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="primary">{{ $info->kategori }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $info->nama }}</td>
            <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $info->kelas }}</td>
            <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $info->tahun }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.info-santri.edit', $info)"
                    :deleteUrl="route('admin.info-santri.destroy', $info)"
                    deleteMessage="Yakin ingin menghapus info santri ini?"
                    :itemName="$info->judul"
                />
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="users"
            title="Belum ada info santri"
            description="Tambahkan info santri pertama untuk ditampilkan di website"
            :createRoute="route('admin.info-santri.create')"
            createLabel="Tambah Info Santri"
        />
    </div>
@endif

@endsection
