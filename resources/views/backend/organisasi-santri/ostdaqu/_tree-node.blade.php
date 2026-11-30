{{-- Satu baris/kartu di tree. Butuh variabel: $item --}}
<div class="org-node {{ $item->tipe === 'ketua' ? 'org-node--ketua' : 'org-node--lainnya' }} {{ $item->aktif ? '' : 'is-inactive' }}">

    <div class="org-node__icon">{{ $item->icon }}</div>

    <div class="org-node__body">
        <div class="org-node__jabatan">{{ $item->jabatan }}</div>
        <div class="org-node__nama">
            {{ $item->nama ?: '—' }}
            @unless ($item->aktif)
                <span class="badge badge-secondary ml-1">Nonaktif</span>
            @endunless
        </div>
    </div>

    <div class="org-node__actions">
        <a href="{{ route('admin.organisasi-santri.ostdaqu.edit', $item) }}"
           class="btn btn-sm btn-outline-warning" title="Edit">
            <i class="fas fa-edit"></i>
        </a>
        <form action="{{ route('admin.organisasi-santri.ostdaqu.destroy', $item) }}"
              method="POST" class="d-inline"
              onsubmit="return confirm('Hapus jabatan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</div>