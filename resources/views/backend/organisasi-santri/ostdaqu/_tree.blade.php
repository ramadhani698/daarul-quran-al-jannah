@php
    // Level 1 = tipe "ketua", level 2 = semua tipe lainnya. Keduanya urut berdasarkan kolom urutan.
    $roots    = $ostdaquPositions->where('tipe', 'ketua')->sortBy('urutan');
    $children = $ostdaquPositions->where('tipe', '!=', 'ketua')->sortBy('urutan');
@endphp

@if ($ostdaquPositions->isEmpty())
    <div class="org-empty">
        <div class="org-empty__icon"><i class="fas fa-sitemap"></i></div>
        <p>Belum ada jabatan di OSTDAQU.</p>
        <a href="{{ route('admin.organisasi-santri.ostdaqu.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah jabatan pertama
        </a>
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