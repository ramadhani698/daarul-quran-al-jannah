@extends('backend.layouts')

@section('title', 'Agenda')

@section('content')

<x-admin.page-header 
    title="Agenda" 
    subtitle="Kelola agenda dan kegiatan pesantren"
    :createRoute="route('admin.info-akademik.agenda.create')"
    createLabel="Tambah Agenda"
/>

@if($agendas->count() > 0)
    <x-admin.table>
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kegiatan</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-40">Tanggal</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($agendas as $agenda)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $agenda->kegiatan }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ $agenda->tanggal }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.info-akademik.agenda.edit', $agenda) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Agenda: {{ $agenda->judul }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.info-akademik.agenda.destroy', $agenda) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus agenda ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Agenda: {{ $agenda->judul }}">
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
            icon="calendar" 
            title="Belum ada agenda" 
            description="Tambahkan agenda pertama untuk kegiatan pesantren"
            :createRoute="route('admin.info-akademik.agenda.create')" 
            createLabel="Tambah Agenda" 
        />
    </div>
@endif

@endsection
