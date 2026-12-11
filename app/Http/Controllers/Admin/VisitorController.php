<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $now = now();
        $hariIni = $now->toDateString();

        // 1. Ringkasan Kartu Atas
        $summary = [
            'today_uniques'   => Visitor::whereDate('created_at', $hariIni)->distinct('session_id')->count('session_id'),
            'today_hits'      => Visitor::whereDate('created_at', $hariIni)->count(),
            'month_uniques'   => Visitor::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->distinct('session_id')->count('session_id'),
            'total_hits'      => Visitor::count(),
            'mobile_percent'  => 0,
            'desktop_percent' => 0,
        ];

        $totalDevice = Visitor::count();
        if ($totalDevice > 0) {
            $mobileCount = Visitor::where('device', 'mobile')->count();
            $summary['mobile_percent'] = round(($mobileCount / $totalDevice) * 100);
            $summary['desktop_percent'] = 100 - $summary['mobile_percent'];
        }

        // 2. Data Grafik 7 Hari Terakhir
        $chart = ['labels' => [], 'data' => []];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = $now->copy()->subDays($i);
            $chart['labels'][] = $tgl->translatedFormat('d M');
            $chart['data'][]   = Visitor::whereDate('created_at', $tgl->toDateString())
                ->distinct('session_id')
                ->count('session_id');
        }

        // 3. Top 7 Halaman Paling Populer
        $topPages = Visitor::select('url', DB::raw('count(*) as total'))
            ->groupBy('url')
            ->orderByDesc('total')
            ->limit(7)
            ->get();

        // 4. Top 7 Referrer (Sumber Datang)
        $topReferers = Visitor::whereNotNull('referer')
            ->select('referer', DB::raw('count(*) as total'))
            ->groupBy('referer')
            ->orderByDesc('total')
            ->limit(7)
            ->get();

        // 5. Tabel Riwayat Kunjungan Terbaru (Pakai Pagination)
        $logs = Visitor::latest()->paginate(15);

        return view('backend.visitors.index', compact(
            'summary', 'chart', 'topPages', 'topReferers', 'logs'
        ));
    }

    public function reset(Request $request)
    {
        if ($request->input('mode') === 'all') {
            Visitor::truncate();
            $pesan = 'Seluruh data log pengunjung berhasil dikosongkan!';
        } else {
            Visitor::where('created_at', '<=', now()->subDays(30))->delete();
            $pesan = 'Log pengunjung yang lebih dari 30 hari berhasil dibersihkan!';
        }

        return back()->with('success', $pesan);
    }
}