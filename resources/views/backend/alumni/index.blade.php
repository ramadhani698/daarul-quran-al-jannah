@extends('backend.layouts')

@section('title', 'Kelola Alumni')

@section('content')

<x-admin.page-header 
    title="Kelola Alumni" 
    subtitle="Kelola data alumni pesantren"
    :createRoute="route('admin.alumni.create')"
    createLabel="Tambah Alumni"
/>

@if($alumnis->count() > 0)
    <x-admin.table :paginator="$alumnis">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-20">Foto</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Tipe</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Profesi/Kampus</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Tahun</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Hafalan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($alumnis as $alumni)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3">
                @if($alumni->foto)
                    <img src="{{ $alumni->foto_url }}" alt="" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                        <x-lucide-user class="w-5 h-5 text-gray-300" />
                    </div>
                @endif
            </td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $alumni->nama }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="primary">{{ ucfirst($alumni->tipe) }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $alumni->profesi_atau_kampus }}</td>
            <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $alumni->tahun_lulus }}</td>
            <td class="px-4 py-3 text-sm text-gray-600 text-center">{{ $alumni->hafalan_juz }} Juz</td>
            <td class="px-4 py-3 text-center">
                <x-admin.toggle-switch 
                    :active="$alumni->is_active" 
                    :url="route('admin.alumni.toggle-active', $alumni)" 
                    label="Status alumni {{ $alumni->nama }}" 
                />
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.alumni.edit', $alumni)"
                    :deleteUrl="route('admin.alumni.destroy', $alumni)"
                    deleteMessage="Yakin ingin menghapus alumni ini?"
                    :itemName="$alumni->nama"
                />
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="user-check"
            title="Belum ada data alumni"
            description="Tambahkan alumni pertama untuk ditampilkan di website"
            :createRoute="route('admin.alumni.create')"
            createLabel="Tambah Alumni"
        />
    </div>
@endif

@endsection
