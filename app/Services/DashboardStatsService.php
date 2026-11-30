<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Alumni;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\InfoSantri;
use App\Models\Prestasi;
use App\Models\Produk;
use App\Models\User;
use App\Constants\PaginationConstants;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Layanan agregasi data ringkasan, metrik statistik,
 * chart tren artikel berita 6 bulan, dan feed aktivitas terbaru untuk dashboard admin.
 */
class DashboardStatsService
{
    /**
     * Kumpulkan seluruh ringkasan statistik dan aktivitas untuk dashboard admin.
     *
     * @return array<string, mixed>
     */
    public function getSummary(): array
    {
        $stats = [
            'santri'   => InfoSantri::count(),
            'alumni'   => Alumni::count(),
            'prestasi' => Prestasi::count(),
            'berita'   => Berita::count(),
            'agenda'   => Agenda::where('is_active', true)->count(),
            'galeri'   => Galeri::count(),
            'produk'   => Produk::count(),
        ];

        // 6 bulan terakhir untuk chart
        $bulanList = collect(range(PaginationConstants::DASHBOARD_CHART_MONTHS - 1, 0))->mapWithKeys(function ($i) {
            $key = Carbon::now()->subMonths($i)->format('Y-m');
            return [$key => 0];
        });

        // ponytail: database-agnostic date formatting for MySQL and SQLite
        $dateFormat = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $beritaCounts = Berita::selectRaw("{$dateFormat} as bulan, count(*) as total")
            ->where('created_at', '>=', Carbon::now()->subMonths(PaginationConstants::DASHBOARD_CHART_MONTHS)->startOfMonth())
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $beritaPerBulan = $bulanList->merge($beritaCounts);

        // Recent activity (5 berita + 5 galeri terakhir digabung)
        $recentBerita = Berita::latest()
            ->take(PaginationConstants::DASHBOARD_RECENT_LIMIT)
            ->get()
            ->map(fn($b) => [
                'type'  => 'berita',
                'label' => $b->judul,
                'url'   => route('admin.berita.edit', $b),
                'time'  => $b->created_at,
            ]);

        $recentGaleri = Galeri::latest()
            ->take(PaginationConstants::DASHBOARD_RECENT_LIMIT)
            ->get()
            ->map(fn($g) => [
                'type'  => 'galeri',
                'label' => $g->judul,
                'url'   => route('admin.galeri.edit', $g),
                'time'  => $g->created_at,
            ]);

        $recentActivity = $recentBerita->concat($recentGaleri)
            ->sortByDesc('time')
            ->take(PaginationConstants::DASHBOARD_FEED_TOTAL);

        return compact('stats', 'beritaPerBulan', 'recentActivity');
    }
}
