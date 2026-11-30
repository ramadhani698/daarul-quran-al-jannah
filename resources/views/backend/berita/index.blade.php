@extends('backend.layouts')

@section('title', 'Kelola Berita')

@section('content')

<x-admin.page-header 
    title="Kelola Berita" 
    subtitle="Kelola artikel dan berita pesantren"
    :createRoute="route('admin.berita.create')"
    createLabel="Tambah Berita"
/>

{{-- Mini Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <x-admin.stat-card 
        size="sm"
        icon="newspaper" 
        label="Total Berita" 
        :value="$stats['total']" 
        color="neutral" 
    />
    <x-admin.stat-card 
        size="sm"
        icon="check" 
        label="Terbit" 
        :value="$stats['terbit']" 
        color="default" 
    />
    <x-admin.stat-card 
        size="sm"
        icon="edit" 
        label="Draf" 
        :value="$stats['draf']" 
        color="warning" 
    />
</div>

@if($beritas->count() > 0 || request()->hasAny(['q', 'status']))
    <x-admin.table :paginator="$beritas">
        <x-slot:filters>
            <form action="{{ route('admin.berita.index') }}" method="GET" class="flex flex-wrap gap-3">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="q" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Cari judul berita..." value="{{ request('q') }}">
                </div>
                <div class="w-40">
                    <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Semua Status</option>
                        <option value="terbit" @selected(request('status') === 'terbit')>Terbit</option>
                        <option value="draf" @selected(request('status') === 'draf')>Draf</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium transition-colors flex items-center gap-2">
                    <x-lucide-search class="w-4 h-4" />
                    Cari
                </button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-600 text-sm font-medium transition-colors">
                        Reset
                    </a>
                @endif
            </form>
        </x-slot:filters>

        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Gambar</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul & Excerpt</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Tanggal</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @forelse($beritas as $berita)
        <tr class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration + $beritas->firstItem() - 1 }}</td>
            <td class="px-4 py-3">
                @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" class="w-16 h-10 object-cover rounded-lg">
                @else
                    <div class="w-16 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                        <x-lucide-image class="w-4 h-4 text-gray-300" />
                    </div>
                @endif
            </td>
            <td class="px-4 py-3">
                <p class="text-sm font-medium text-gray-800">{{ $berita->judul }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($berita->excerpt, 60) }}</p>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $berita->tanggal_publish->format('d M Y') }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.toggle-switch 
                    :active="$berita->status === 'terbit'" 
                    :url="route('admin.berita.toggle-active', $berita)" 
                    label="Status publikasi {{ $berita->judul }}" 
                />
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.berita.edit', $berita)"
                    :deleteUrl="route('admin.berita.destroy', $berita)"
                    deleteMessage="Yakin ingin menghapus berita ini?"
                    :itemName="$berita->judul"
                />
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-4 py-12 text-center text-sm text-gray-400">
                Tidak ada berita yang sesuai dengan filter pencarian.
            </td>
        </tr>
        @endforelse
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="newspaper"
            title="Belum ada berita"
            description="Tambahkan berita pertama untuk ditampilkan di website"
            :createRoute="route('admin.berita.create')"
            createLabel="Tambah Berita"
        />
    </div>
@endif

@endsection
