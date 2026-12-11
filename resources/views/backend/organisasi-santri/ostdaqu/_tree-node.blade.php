{{-- Satu kartu di tree. Butuh variabel: $item --}}
@include('backend.organisasi-santri._card', [
    'variant'   => $item->tipe === 'ketua' ? 'ketua' : 'default',
    'icon'      => $item->icon,
    'label'     => $item->jabatan,
    'nama'      => $item->nama,
    'aktif'     => $item->aktif,
    'urutan'    => $item->urutan,
    'editUrl'   => route('admin.organisasi-santri.ostdaqu.edit', $item),
    'deleteUrl' => route('admin.organisasi-santri.ostdaqu.destroy', $item),
    'confirm'   => 'Hapus jabatan ini?',
])