@extends('backend.layouts')

@section('title', 'Kelola Stats')

@section('content')

<x-admin.page-header 
    title="Kelola Stats" 
    subtitle="Section statistik halaman utama"
    :createRoute="route('admin.stats.create')"
    createLabel="Tambah Stat"
/>

@php
    $activeStats = $stats->where('is_active', true);
@endphp

{{-- Preview Section --}}
@if($activeStats->count() > 0)
<div class="rounded-2xl border border-gray-100 shadow-sm bg-white p-6 mb-6">
    <div class="flex items-center gap-2 mb-4">
        <x-lucide-eye class="w-4 h-4 text-gray-400" />
        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Preview</span>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($activeStats as $stat)
            <div class="text-center p-4 rounded-xl border border-gray-100 bg-gray-50">
                <div class="mb-2 text-3xl text-primary-600">
                    <i class="{{ $stat->icon }}"></i>
                </div>
                <div class="font-bold text-xl text-gray-800">{{ $stat->number }}</div>
                <div class="text-sm text-gray-400 mt-1">{{ $stat->label }}</div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Table --}}
@if($stats->count() > 0)
    <x-admin.table tableId="statsTable" tbodyId="sortableStats">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-12">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Ikon</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Angka</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Label</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Urutan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach ($stats as $stat)
        <tr data-id="{{ $stat->id }}" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3">
                <div class="drag-handle cursor-grab active:cursor-grabbing">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </div>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-primary-50 flex items-center justify-center text-primary-600">
                        <i class="{{ $stat->icon }}"></i>
                    </div>
                    <code class="text-xs text-gray-500">{{ $stat->icon }}</code>
                </div>
            </td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-700">{{ $stat->number }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $stat->label }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="neutral">{{ $stat->order }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.toggle-switch 
                    :active="$stat->is_active" 
                    :url="route('admin.stats.toggle-active', $stat)" 
                    label="Status statistik {{ $stat->label }}" 
                />
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.stats.edit', $stat)"
                    :deleteUrl="route('admin.stats.destroy', $stat)"
                    deleteMessage="Yakin ingin menghapus statistik ini?"
                    :itemName="$stat->label"
                />
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="bar-chart-2"
            title="Belum ada data statistik"
            description="Tambahkan stat pertama untuk ditampilkan di homepage"
            :createRoute="route('admin.stats.create')"
            createLabel="Tambah Stat"
        />
    </div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableStats');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);
            fetch('{{ route('admin.stats.update-order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ order: ids })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .catch(() => {
                alert('Gagal menyimpan urutan baru. Silakan coba lagi.');
                location.reload();
            });
        }
    });
}
</script>
@endpush
