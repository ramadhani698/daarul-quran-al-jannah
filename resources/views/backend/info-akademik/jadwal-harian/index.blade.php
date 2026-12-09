@extends('backend.layouts')

@section('title', 'Jadwal Harian')

@section('content')

<x-admin.page-header 
    title="Jadwal Harian" 
    subtitle="Kelola jadwal kegiatan harian santri. Drag untuk mengurutkan."
    :createRoute="route('admin.info-akademik.jadwal-harian.create')"
    createLabel="Tambah Jadwal"
/>

@if($jadwals->count() > 0)
    <x-admin.table tbodyId="jadwal-sortable">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-10"></th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Jam Mulai</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Jam Selesai</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kegiatan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($jadwals as $jadwal)
        <tr data-id="{{ $jadwal->id }}" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-center text-gray-300">
                <span class="drag-handle cursor-grab active:cursor-grabbing">
                    <x-lucide-grip-vertical class="w-4 h-4" />
                </span>
            </td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jadwal->jam_mulai }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jadwal->jam_selesai }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $jadwal->kegiatan }}</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.info-akademik.jadwal-harian.edit', $jadwal) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                       title="Edit"
                       aria-label="Edit Jadwal: {{ $jadwal->kegiatan }}">
                        <x-lucide-pencil class="w-4 h-4" />
                    </a>
                    <form action="{{ route('admin.info-akademik.jadwal-harian.destroy', $jadwal) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus jadwal ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors"
                                title="Hapus"
                                aria-label="Hapus Jadwal: {{ $jadwal->kegiatan }}">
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
            icon="clock" 
            title="Belum ada jadwal harian" 
            description="Tambahkan jadwal kegiatan harian santri" 
            :createRoute="route('admin.info-akademik.jadwal-harian.create')" 
            createLabel="Tambah Jadwal" 
        />
    </div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    const jadwalSortable = document.getElementById('jadwal-sortable');
    if (jadwalSortable) {
        Sortable.create(jadwalSortable, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                const order = [...jadwalSortable.querySelectorAll('tr[data-id]')]
                    .map(row => row.dataset.id);

                fetch('{{ route('admin.info-akademik.jadwal-harian.update-order') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order })
                });
            }
        });
    }
</script>
@endpush
