<?php

namespace App\Actions;

use App\Models\Mudabbir;

/**
 * Memproses input teks nama mudabbir multi-baris dari textarea,
 * membersihkan baris kosong, dan melakukan penyimpanan massal (bulk insert).
 */
class StoreMudabbirBulkAction
{
    /**
     * Eksekusi penyimpanan nama mudabbir secara massal per kamar.
     *
     * @param array{kamar: string, nama_list: string, aktif?: bool} $data
     * @return int Jumlah record mudabbir yang berhasil disimpan
     */
    public function execute(array $data): int
    {
        $namaLines = explode("\n", str_replace("\r", "", $data['nama_list']));
        $namaList  = array_filter(array_map('trim', $namaLines));

        $urutanAwal = (int) (Mudabbir::where('kamar', $data['kamar'])->max('urutan') ?? 0);
        $count = 0;

        foreach (array_values($namaList) as $index => $nama) {
            Mudabbir::create([
                'nama'   => $nama,
                'kamar'  => $data['kamar'],
                'urutan' => $urutanAwal + $index + 1,
                'aktif'  => $data['aktif'] ?? true,
            ]);
            $count++;
        }

        return $count;
    }
}
