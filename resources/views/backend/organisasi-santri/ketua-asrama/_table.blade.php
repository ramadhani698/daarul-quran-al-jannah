<div class="org-toolbar">
    <p>Ketua dari tiap asrama.</p>
    <a href="{{ route('admin.organisasi-santri.ketua-asrama.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Ketua Asrama
    </a>
</div>

@if (count($ketuaAsrama) === 0)
    <div class="org-empty">
        <div class="org-empty__icon"><i class="fas fa-building"></i></div>
        <p>Belum ada data ketua asrama.</p>
    </div>
@else
    <div class="org-grid">
        @foreach ($ketuaAsrama as $item)
            @include('backend.organisasi-santri._card', [
                'icon'      => $item->icon,
                'label'     => $item->nama_asrama,
                'nama'      => $item->nama_ketua,
                'aktif'     => $item->aktif,
                'urutan'    => $item->urutan,
                'editUrl'   => route('admin.organisasi-santri.ketua-asrama.edit', $item),
                'deleteUrl' => route('admin.organisasi-santri.ketua-asrama.destroy', $item),
                'confirm'   => 'Hapus ketua asrama ini?',
            ])
        @endforeach
    </div>
@endif