@extends('backend.layouts')

@section('title', 'Info Akademik')

@section('content')

<x-admin.page-header 
    title="Info Akademik" 
    description="Kelola informasi akademik pesantren"
/>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden" x-data="{ tab: 'jadwal' }">
    {{-- Tabs --}}
    <div class="flex border-b border-gray-100 overflow-x-auto">
        <button @click="tab = 'jadwal'" 
                :class="tab === 'jadwal' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Jadwal Harian
        </button>
        <button @click="tab = 'kurikulum'" 
                :class="tab === 'kurikulum' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Kurikulum
        </button>
        <button @click="tab = 'evaluasi'" 
                :class="tab === 'evaluasi' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Evaluasi
        </button>
        <button @click="tab = 'prestasi'" 
                :class="tab === 'prestasi' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Prestasi
        </button>
        <button @click="tab = 'agenda'" 
                :class="tab === 'agenda' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Agenda
        </button>
    </div>

    {{-- Jadwal Harian --}}
    <div x-show="tab === 'jadwal'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Jadwal Harian</h3>
            <a href="{{ route('admin.info-akademik.jadwal-harian.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($jadwals->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Waktu</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kegiatan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwals as $jadwal)
                    <tr class="border-b border-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $jadwal->waktu }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $jadwal->kegiatan }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.info-akademik.jadwal-harian.edit', $jadwal) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors" title="Edit" aria-label="Edit Jadwal: {{ $jadwal->kegiatan }}">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.info-akademik.jadwal-harian.destroy', $jadwal) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus jadwal ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors" title="Hapus" aria-label="Hapus Jadwal: {{ $jadwal->kegiatan }}">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data jadwal harian</p>
        @endif
    </div>

    {{-- Kurikulum --}}
    <div x-show="tab === 'kurikulum'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Kurikulum</h3>
            <a href="{{ route('admin.info-akademik.kurikulum.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-2">Kolom Kiri</p>
                @forelse($kurikulum_kiri as $item)
                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 mb-2">
                        <span class="text-sm text-gray-700">{{ $item->judul }}</span>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.info-akademik.kurikulum.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                                <x-lucide-pencil class="w-3 h-3" />
                            </a>
                            <form action="{{ route('admin.info-akademik.kurikulum.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus kurikulum ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                    <x-lucide-trash-2 class="w-3 h-3" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data</p>
                @endforelse
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600 mb-2">Kolom Kanan</p>
                @forelse($kurikulum_kanan as $item)
                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 mb-2">
                        <span class="text-sm text-gray-700">{{ $item->judul }}</span>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.info-akademik.kurikulum.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                                <x-lucide-pencil class="w-3 h-3" />
                            </a>
                            <form action="{{ route('admin.info-akademik.kurikulum.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus kurikulum ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                    <x-lucide-trash-2 class="w-3 h-3" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Evaluasi --}}
    <div x-show="tab === 'evaluasi'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Evaluasi</h3>
            <a href="{{ route('admin.info-akademik.evaluasi.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-2">Kolom Kiri</p>
                @forelse($evaluasi_kiri as $item)
                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 mb-2">
                        <span class="text-sm text-gray-700">{{ $item->judul }}</span>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.info-akademik.evaluasi.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                                <x-lucide-pencil class="w-3 h-3" />
                            </a>
                            <form action="{{ route('admin.info-akademik.evaluasi.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus evaluasi ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                    <x-lucide-trash-2 class="w-3 h-3" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data</p>
                @endforelse
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600 mb-2">Kolom Kanan</p>
                @forelse($evaluasi_kanan as $item)
                    <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 mb-2">
                        <span class="text-sm text-gray-700">{{ $item->judul }}</span>
                        <div class="flex gap-1">
                            <a href="{{ route('admin.info-akademik.evaluasi.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                                <x-lucide-pencil class="w-3 h-3" />
                            </a>
                            <form action="{{ route('admin.info-akademik.evaluasi.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus evaluasi ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                    <x-lucide-trash-2 class="w-3 h-3" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Prestasi --}}
    <div x-show="tab === 'prestasi'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Prestasi</h3>
            <a href="{{ route('admin.info-akademik.prestasi.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($prestasis->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deskripsi</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestasis as $prestasi)
                    <tr class="border-b border-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $prestasi->judul }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($prestasi->deskripsi, 60) }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.info-akademik.prestasi.edit', $prestasi) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors" title="Edit" aria-label="Edit Prestasi: {{ $prestasi->judul }}">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.info-akademik.prestasi.destroy', $prestasi) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus prestasi ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data prestasi</p>
        @endif
    </div>

    {{-- Agenda --}}
    <div x-show="tab === 'agenda'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Agenda</h3>
            <a href="{{ route('admin.info-akademik.agenda.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($agendas->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kegiatan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agendas as $agenda)
                    <tr class="border-b border-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $agenda->tanggal }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $agenda->kegiatan }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.info-akademik.agenda.edit', $agenda) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors" title="Edit" aria-label="Edit Agenda: {{ $agenda->judul }}">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.info-akademik.agenda.destroy', $agenda) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus agenda ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data agenda</p>
        @endif
    </div>

</div>

@endsection
