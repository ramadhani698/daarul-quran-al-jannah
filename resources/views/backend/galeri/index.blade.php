@extends('backend.layouts')

@section('title', 'Kelola Galeri')

@section('content')

<x-admin.page-header 
    title="Kelola Galeri" 
    subtitle="Kelola foto dan gambar galeri"
    :createRoute="route('admin.galeri.create')"
    createLabel="Tambah Galeri"
/>

@if($galeris->count() > 0)
    <x-admin.table tableId="galeriTable" tbodyId="sortableGaleri">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-12">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Foto</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Judul</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Deskripsi</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-24">Urutan</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Status</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-32">Aksi</th>
            </tr>
        </x-slot:head>

        @foreach($galeris as $galeri)
        <tr data-id="{{ $galeri->id }}" class="border-b border-gray-50 hover:bg-gray-50/50">
            <td class="px-4 py-3">
                <div class="drag-handle cursor-grab active:cursor-grabbing">
                    <x-lucide-grip-vertical class="w-4 h-4 text-gray-300" />
                </div>
            </td>
            <td class="px-4 py-3">
                <img src="{{ asset('storage/' . $galeri->foto) }}" alt="" class="w-16 h-10 object-cover rounded-lg">
            </td>
            <td class="px-4 py-3 text-sm font-medium text-gray-700">{{ $galeri->judul }}</td>
            <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($galeri->deskripsi, 60) }}</td>
            <td class="px-4 py-3 text-center">
                <x-admin.badge variant="neutral">{{ $galeri->urutan }}</x-admin.badge>
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.toggle-switch 
                    :active="$galeri->is_active" 
                    :url="route('admin.galeri.toggle-active', $galeri)" 
                    label="Status galeri {{ $galeri->judul }}" 
                />
            </td>
            <td class="px-4 py-3 text-center">
                <x-admin.action-dropdown 
                    :editUrl="route('admin.galeri.edit', $galeri)"
                    :deleteUrl="route('admin.galeri.destroy', $galeri)"
                    deleteMessage="Yakin ingin menghapus galeri ini?"
                    :itemName="$galeri->judul"
                />
            </td>
        </tr>
        @endforeach
    </x-admin.table>
@else
    <div class="rounded-2xl border border-gray-100 shadow-sm bg-white overflow-hidden">
        <x-admin.empty-state 
            icon="images"
            title="Belum ada galeri"
            description="Upload foto pertama untuk ditampilkan di galeri"
            :createRoute="route('admin.galeri.create')"
            createLabel="Tambah Galeri"
        />
    </div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const tbody = document.getElementById('sortableGaleri');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')].map(tr => tr.dataset.id);
            fetch('{{ route('admin.galeri.update-order') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ orders: ids })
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

function toggleStatus(id, btn) {
    fetch(`/admin/galeri/${id}/toggle-active`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.is_active) {
            btn.className = 'inline-flex px-2 py-0.5 rounded-full text-xs font-medium transition-colors bg-emerald-50 text-emerald-700 hover:bg-emerald-100';
            btn.textContent = 'Aktif';
        } else {
            btn.className = 'inline-flex px-2 py-0.5 rounded-full text-xs font-medium transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200';
            btn.textContent = 'Nonaktif';
        }
    })
    .catch(() => {
        alert('Gagal memperbarui status. Silakan coba lagi.');
        location.reload();
    });
}
</script>
@endpush
