@extends('backend.layouts')

@section('title', 'Data Carousel')

@section('content')

<x-admin.page-header 
    title="Data Carousel" 
    subtitle="Kelola gambar carousel di halaman homepage"
    :createRoute="route('admin.carousel.create')"
    createLabel="Tambah Carousel"
/>

@if($carousels->count() > 0)
    <x-admin.table tableId="carouselTable" tbodyId="sortableCarousel">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-12">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Image</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Order</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-36">Created At</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($carousels as $carousel)
        <tr data-id="{{ $carousel->id }}" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3">
                <div class="drag-handle cursor-grab active:cursor-grabbing">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </div>
            </td>
            <td class="px-4 py-3">
                <img src="{{ asset('storage/' . $carousel->image) }}" 
                     alt="Carousel" 
                     class="w-24 h-14 object-cover rounded-lg">
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="neutral">{{ $carousel->order }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.toggle-switch 
                    :active="$carousel->is_active" 
                    :url="route('admin.carousel.toggle-active', $carousel)" 
                    label="Status carousel #{{ $carousel->order }}" 
                />
            </td>
            <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $carousel->created_at->format('d M Y') }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.carousel.edit', $carousel->id)"
                    :deleteUrl="route('admin.carousel.destroy', $carousel->id)"
                    deleteMessage="Yakin ingin menghapus carousel ini?"
                    :itemName="'Carousel #' . $carousel->order"
                />
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="image"
            title="Belum ada data carousel"
            description="Tambahkan carousel pertama untuk ditampilkan di homepage"
            :createRoute="route('admin.carousel.create')"
            createLabel="Tambah Carousel"
        />
    </div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableCarousel');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);
            fetch('{{ route('admin.carousel.update-order') }}', {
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
