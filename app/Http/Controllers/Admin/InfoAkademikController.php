<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use App\Models\Evaluasi;
use App\Models\JadwalHarian;
use App\Models\Prestasi;
use App\Models\Agenda;

class InfoAkademikController extends Controller
{
/**
     * Tampilkan halaman rangkuman info akademik (kurikulum, evaluasi, jadwal, prestasi, agenda).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('backend.info-akademik.index', array_merge(
            $this->getKurikulumEvaluasiData(),
            $this->getTabelData()
        ));
    }

    /**
     * Mengambil data kurikulum dan evaluasi yang ditampilkan dalam 2 kolom
     * di tab preview. Kolom kiri/kanan dipisah supaya view bisa render
     * dua kolom tanpa perlu filter di Blade.
     *
     * ponytail: pakai scope kolomKiri/kolomKanan yang sudah ada di model,
     * bukan where() langsung — upgrade path: kalau tipe bertambah, cukup
     * tambah scope baru di model.
     */
    private function getKurikulumEvaluasiData(): array
    {
        return [
            'kurikulum_kiri'  => Kurikulum::kolomKiri()->get(),
            'kurikulum_kanan' => Kurikulum::kolomKanan()->get(),
            'evaluasi_kiri'   => Evaluasi::kolomKiri()->get(),
            'evaluasi_kanan'  => Evaluasi::kolomKanan()->get(),
        ];
    }

    /**
     * Mengambil data yang ditampilkan dalam tabel per tab:
     * jadwal harian, prestasi, dan agenda — semuanya diurutkan
     * berdasarkan urutan yang sudah diset admin.
     */
    private function getTabelData(): array
    {
        return [
            'jadwals'   => JadwalHarian::orderBy('urutan')->get(),
            'prestasis' => Prestasi::orderBy('urutan')->get(),
            'agendas'   => Agenda::orderBy('urutan')->get(),
        ];
    }
}
