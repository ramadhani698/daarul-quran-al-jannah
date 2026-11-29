@extends('backend.layouts')

@section('title', 'Organisasi Santri')

@section('content')

<x-admin.page-header 
    title="Organisasi Santri" 
    description="Kelola organisasi dan kepengurusan santri"
/>

<div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden" x-data="{ tab: 'ostdaqu' }">
    {{-- Tabs --}}
    <div class="flex border-b border-gray-100 overflow-x-auto">
        <button @click="tab = 'ostdaqu'" 
                :class="tab === 'ostdaqu' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            OSTDAQU
        </button>
        <button @click="tab = 'mudabbir'" 
                :class="tab === 'mudabbir' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Mudabbir
        </button>
        <button @click="tab = 'ketua-kelas'" 
                :class="tab === 'ketua-kelas' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Ketua Kelas
        </button>
        <button @click="tab = 'ketua-asrama'" 
                :class="tab === 'ketua-asrama' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="px-6 py-3 text-sm font-medium border-b-2 whitespace-nowrap transition-colors">
            Ketua Asrama
        </button>
    </div>

    {{-- OSTDAQU --}}
    <div x-show="tab === 'ostdaqu'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">OSTDAQU (Organisasi Siswa Tahfidz Daarul Qur'an Al-Jannah)</h3>
            <a href="{{ route('admin.organisasi-santri.ostdaqu.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($ostdaquPositions->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jabatan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Tipe</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ostdaquPositions as $pos)
                    <tr class="border-b border-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $pos->nama }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $pos->jabatan }}</td>
                        <td class="px-4 py-3 text-center">
                            <x-admin.badge variant="primary">{{ $pos->tipe }}</x-admin.badge>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.organisasi-santri.ostdaqu.edit', $pos) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-primary-50 hover:text-primary-600 transition-colors" title="Edit" aria-label="Edit Posisi OSTDAQU: {{ $pos->nama }}">
                                    <x-lucide-pencil class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.organisasi-santri.ostdaqu.destroy', $pos) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus posisi OSTDAQU ini?')" class="p-1.5 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-600 transition-colors" title="Hapus" aria-label="Hapus Posisi OSTDAQU: {{ $pos->nama }}">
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
            <p class="text-center py-8 text-gray-400">Belum ada data OSTDAQU</p>
        @endif
    </div>

    {{-- Mudabbir --}}
    <div x-show="tab === 'mudabbir'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Mudabbir</h3>
            <a href="{{ route('admin.organisasi-santri.mudabbir.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($mudabbir->count() > 0)
            @foreach($mudabbir as $kamar => $items)
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-600 mb-2">{{ $kamar }}</p>
                    <div class="space-y-2">
                        @foreach($items as $item)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100">
                            <span class="text-sm text-gray-700">{{ $item->nama }}</span>
                            <div class="flex gap-1">
                                <a href="{{ route('admin.organisasi-santri.mudabbir.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                                    <x-lucide-pencil class="w-3 h-3" />
                                </a>
                                <form action="{{ route('admin.organisasi-santri.mudabbir.destroy', $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus mudabbir ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                        <x-lucide-trash-2 class="w-3 h-3" />
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data mudabbir</p>
        @endif
    </div>

    {{-- Ketua Kelas --}}
    <div x-show="tab === 'ketua-kelas'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Ketua Kelas</h3>
            <a href="{{ route('admin.organisasi-santri.ketua-kelas.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($ketuaKelas->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($ketuaKelas as $item)
                <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $item->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $item->kelas }}</p>
                    </div>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.organisasi-santri.ketua-kelas.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                            <x-lucide-pencil class="w-3 h-3" />
                        </a>
                        <form action="{{ route('admin.organisasi-santri.ketua-kelas.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus ketua kelas ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                <x-lucide-trash-2 class="w-3 h-3" />
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data ketua kelas</p>
        @endif
    </div>

    {{-- Ketua Asrama --}}
    <div x-show="tab === 'ketua-asrama'" class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Ketua Asrama</h3>
            <a href="{{ route('admin.organisasi-santri.ketua-asrama.create') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah
            </a>
        </div>
        @if($ketuaAsrama->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($ketuaAsrama as $item)
                <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $item->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $item->asrama }}</p>
                    </div>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.organisasi-santri.ketua-asrama.edit', $item) }}" class="p-1 rounded bg-gray-100 hover:bg-primary-50 hover:text-primary-600">
                            <x-lucide-pencil class="w-3 h-3" />
                        </a>
                        <form action="{{ route('admin.organisasi-santri.ketua-asrama.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus ketua asrama ini?')" class="p-1 rounded bg-gray-100 hover:bg-red-50 hover:text-red-600">
                                <x-lucide-trash-2 class="w-3 h-3" />
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-center py-8 text-gray-400">Belum ada data ketua asrama</p>
        @endif
    </div>

</div>

@endsection
