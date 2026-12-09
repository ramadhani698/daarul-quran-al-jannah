@php
    // Level 1 = tipe "ketua", level 2 = semua tipe lainnya. Keduanya urut berdasarkan kolom urutan.
    $roots    = $ostdaquPositions->where('tipe', 'ketua')->sortBy('urutan');
    $children = $ostdaquPositions->where('tipe', '!=', 'ketua')->sortBy('urutan');
@endphp

@if ($ostdaquPositions->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="fas fa-sitemap fa-2x mb-2 d-block" style="opacity:.25;"></i>
        Belum ada data. <a href="{{ route('admin.organisasi-santri.ostdaqu.create') }}">Tambah jabatan sekarang</a>.
    </div>
@elseif ($roots->isEmpty())
    {{-- Belum ada ketua: tampilkan jabatan lain sebagai daftar biasa tanpa garis --}}
    <div class="org-vtree">
        <div class="org-vroots">
            @foreach ($children as $item)
                @include('backend.organisasi-santri.ostdaqu._tree-node', ['item' => $item])
            @endforeach
        </div>
    </div>
@else
    <div class="org-vtree">

        {{-- Level 1: ketua (kalau lebih dari satu, ditumpuk ke bawah) --}}
        <div class="org-vroots {{ $children->isNotEmpty() ? 'has-children' : '' }}">
            @foreach ($roots as $item)
                @include('backend.organisasi-santri.ostdaqu._tree-node', ['item' => $item])
            @endforeach
        </div>

        {{-- Level 2: jabatan lainnya, turun ke bawah --}}
        @if ($children->isNotEmpty())
            <ul class="org-vlist">
                @foreach ($children as $item)
                    <li>
                        @include('backend.organisasi-santri.ostdaqu._tree-node', ['item' => $item])
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif

@push('styles')
<style>
    /* ===== Tree vertikal ===== */
    .org-vtree {
        --org-line: #cbd5e1;
        --org-indent: 28px;   /* jarak garis samping ke kartu anak */
        --org-trunk: 22px;    /* posisi garis samping dari tepi kiri */
        max-width: 640px;
    }

    .org-vroots {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .org-vroots.has-children { margin-bottom: 10px; }

    .org-vlist {
        list-style: none;
        margin: 0 0 0 var(--org-trunk);
        padding: 0 0 0 var(--org-indent);
        position: relative;
    }
    /* garis pendek dari ketua turun ke garis samping */
    .org-vlist::before {
        content: '';
        position: absolute;
        left: 0;
        top: -10px;
        height: 10px;
        border-left: 2px solid var(--org-line);
    }

    .org-vlist > li {
        position: relative;
        padding: 4px 0;
    }
    /* garis mendatar menuju kartu */
    .org-vlist > li::before {
        content: '';
        position: absolute;
        left: calc(-1 * var(--org-indent));
        top: 50%;
        width: var(--org-indent);
        border-top: 2px solid var(--org-line);
    }
    /* garis tegak (garis samping); item terakhir berhenti di tengah */
    .org-vlist > li::after {
        content: '';
        position: absolute;
        left: calc(-1 * var(--org-indent));
        top: 0;
        bottom: 0;
        border-left: 2px solid var(--org-line);
    }
    .org-vlist > li:last-child::after { bottom: auto; height: 50%; }
    .org-vlist > li:first-child::after { top: -4px; }  /* nyambung ke stem di atasnya */

    /* ===== Kartu ===== */
    .org-node {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .6rem .75rem;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid #17a2b8;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }
    .org-node--ketua { border-left-color: #ffc107; }
    .org-node.is-inactive { opacity: .55; }

    .org-node__icon {
        flex: 0 0 40px;
        text-align: center;
        font-size: 1.5rem;
        line-height: 1;
    }
    .org-node__body { flex: 1 1 auto; min-width: 0; }
    .org-node__jabatan {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #6b7280;
    }
    .org-node__nama { font-weight: 700; word-break: break-word; }
    .org-node__actions { flex: 0 0 auto; white-space: nowrap; }

    @media (max-width: 575.98px) {
        .org-vtree { --org-indent: 18px; --org-trunk: 14px; }
        .org-node { flex-wrap: wrap; }
        .org-node__actions { margin-left: 52px; }
    }
</style>
@endpush