<?php

namespace App\Traits;

/**
 * Menyediakan logic reorder / drag-and-drop urutan generik
 * yang dipakai lintas controller admin (galeri, produk, statistik, jadwal).
 */
trait HandlesReorder
{
    /**
     * Update kolom urutan berdasarkan array ID yang dikirim dari frontend.
     *
     * @param string $modelClass FQCN class model yang akan diperbarui urutannya
     * @param array<int, int|string> $orderedIds Daftar ID record dalam urutan baru
     * @param string $orderColumn Nama kolom urutan (default: 'urutan')
     * @return void
     */
    protected function reorderModels(string $modelClass, array $orderedIds, string $orderColumn = 'urutan'): void
    {
        foreach ($orderedIds as $index => $id) {
            $modelClass::where('id', $id)->update([$orderColumn => $index + 1]);
        }
    }
}
