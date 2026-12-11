{{--
    Kartu satu orang/jabatan, dipakai semua tab organisasi.
    Variabel: $nama, $editUrl, $deleteUrl
    Opsional: $icon, $label, $aktif (default true), $urutan, $variant ('ketua' | 'default'), $confirm
--}}
@php
    $variant = $variant ?? 'default';
    $label   = $label ?? '';
    $aktif   = $aktif ?? true;
    $urutan  = $urutan ?? null;
    $confirm = $confirm ?? 'Hapus data ini?';
    $initial = mb_strtoupper(mb_substr(trim((string) $nama) ?: '?', 0, 1));
@endphp

<div class="org-card {{ $variant === 'ketua' ? 'org-card--ketua' : '' }} {{ $aktif ? '' : 'is-inactive' }}">

    <div class="org-card__avatar" aria-hidden="true">
        @if (!empty($icon))
            <span class="org-card__emoji">{{ $icon }}</span>
        @else
            {{ $initial }}
        @endif
    </div>

    <div class="org-card__body">
        @if ($label !== '')
            <div class="org-card__label">{{ $label }}</div>
        @endif
        <div class="org-card__nama">{{ $nama ?: '—' }}</div>
        @if (!is_null($urutan) || !$aktif)
            <div class="org-card__meta">
                @if (!is_null($urutan)) <span>Urutan {{ $urutan }}</span> @endif
                @unless ($aktif) <span class="org-card__off">Nonaktif</span> @endunless
            </div>
        @endif
    </div>

    <div class="org-card__actions">
        <a href="{{ $editUrl }}" class="btn org-btn" title="Edit" aria-label="Edit {{ $nama }}">
            <i class="fas fa-pen"></i>
        </a>
        <form action="{{ $deleteUrl }}" method="POST" class="d-inline"
              onsubmit="return confirm({{ \Illuminate\Support\Js::from($confirm) }})">
            @csrf @method('DELETE')
            <button type="submit" class="btn org-btn org-btn--danger" title="Hapus" aria-label="Hapus {{ $nama }}">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</div>