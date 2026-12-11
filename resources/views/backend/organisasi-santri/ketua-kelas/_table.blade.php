<div class="org-toolbar">
    <p>Ketua dari tiap kelas.</p>
    <a href="{{ route('admin.organisasi-santri.ketua-kelas.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Ketua Kelas
    </a>
</div>

@if (count($ketuaKelas) === 0)
    <div class="org-empty">
        <div class="org-empty__icon"><i class="fas fa-book"></i></div>
        <p>Belum ada data ketua kelas.</p>
    </div>
@else
    <div class="org-grid">
        @foreach ($ketuaKelas as $item)
            @include('backend.organisasi-santri._card', [
                'icon'      => $item->icon,
                'label'     => $item->nama_kelas,
                'nama'      => $item->nama_ketua,
                'aktif'     => $item->aktif,
                'urutan'    => $item->urutan,
                'editUrl'   => route('admin.organisasi-santri.ketua-kelas.edit', $item),
                'deleteUrl' => route('admin.organisasi-santri.ketua-kelas.destroy', $item),
                'confirm'   => 'Hapus ketua kelas ini?',
            ])
        @endforeach
    </div>
@endif