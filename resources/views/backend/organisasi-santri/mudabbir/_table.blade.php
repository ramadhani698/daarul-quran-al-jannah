<div class="org-toolbar">
    <p>Daftar mudabbir, dikelompokkan per kamar.</p>
    <a href="{{ route('admin.organisasi-santri.mudabbir.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Mudabbir
    </a>
</div>

@if (count($mudabbir) === 0)
    <div class="org-empty">
        <div class="org-empty__icon"><i class="fas fa-user-tie"></i></div>
        <p>Belum ada data mudabbir.</p>
    </div>
@else
    @foreach ($mudabbir as $kamar => $items)
        <section class="org-group">
            <header class="org-group__head">
                <h3>{{ $kamar }}</h3>
                <span class="org-group__count">{{ count($items) }} orang</span>
            </header>

            <div class="org-grid">
                @foreach ($items as $item)
                    @include('backend.organisasi-santri._card', [
                        'label'     => 'Mudabbir',
                        'nama'      => $item->nama,
                        'aktif'     => $item->aktif,
                        'urutan'    => $item->urutan,
                        'editUrl'   => route('admin.organisasi-santri.mudabbir.edit', $item),
                        'deleteUrl' => route('admin.organisasi-santri.mudabbir.destroy', $item),
                        'confirm'   => 'Hapus mudabbir ini?',
                    ])
                @endforeach
            </div>
        </section>
    @endforeach
@endif