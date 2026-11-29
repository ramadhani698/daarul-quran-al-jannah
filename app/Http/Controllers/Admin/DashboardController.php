<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardStatsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan ringkasan statistik, chart tren berita, dan feed aktivitas terbaru.
     *
     * @param DashboardStatsService $statsService Layanan penyedia agregasi statistik dashboard
     * @return View
     */
    public function index(DashboardStatsService $statsService): View
    {
        return view('backend.dashboard', $statsService->getSummary());
    }
}
