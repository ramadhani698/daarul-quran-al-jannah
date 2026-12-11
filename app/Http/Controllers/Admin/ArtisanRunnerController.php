<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class ArtisanRunnerController extends Controller
{
    // Verifikasi sandi sebelum masuk
    public function verifySecret(Request $request)
    {
        $request->validate([
            'secret' => ['required', 'digits:6'],
        ]);

        $validSecret = (string) config('app.artisan_secret');

        if ($validSecret !== '' && hash_equals($validSecret, (string) $request->input('secret'))) {
            session(['artisan_runner_unlocked' => true]);

            return response()->json([
                'success'  => true,
                'redirect' => route('admin.artisan.index'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Kode otorisasi salah.',
        ], 403);
    }

    public function index()
    {
        // Kunci halaman: Jika belum memasukkan sandi, tendang kembali ke dashboard!
        if (!session('artisan_runner_unlocked')) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda belum memasukkan sandi pengembang.');
        }

        // 1. Hitung Ukuran File Log di storage/logs
        $logPath = storage_path('logs');
        $logFiles = File::exists($logPath) ? File::glob("{$logPath}/*.log") : [];
        $totalLogSize = 0;
        foreach ($logFiles as $file) {
            $totalLogSize += File::size($file);
        }

        // 2. Info Status Sistem
        $systemInfo = [
            'env'           => config('app.env', 'production'),
            'app_version'   => 'v1.0.0',
            'php_version'   => PHP_VERSION,
            'laravel_ver'   => app()->version(),
            'cache_driver'  => strtoupper(config('cache.default', 'file')),
            'log_size'      => $this->formatBytes($totalLogSize),
            'log_count'     => count($logFiles),
        ];

        return view('backend.artisan.index', compact('systemInfo'));
    }

    public function run(Request $request)
    {
        $action = $request->input('action');

        try {
            $output = '';

            switch ($action) {
                // 1. Clear All Caches
                case 'optimize_clear':
                    Artisan::call('optimize:clear');
                    $output = Artisan::output();
                    $msg = 'Semua cache (config, route, view, app) berhasil dibersihkan!';
                    break;

                // 2. Clear Blade Views
                case 'view_clear':
                    Artisan::call('view:clear');
                    $output = Artisan::output();
                    $msg = 'Semua compiled blade view berhasil dihapus!';
                    break;

                // 3. Clear System Logs
                case 'clear_logs':
                    $logPath = storage_path('logs');
                    $files = File::glob("{$logPath}/*.log");
                    $deleted = 0;
                    foreach ($files as $file) {
                        File::delete($file);
                        $deleted++;
                    }
                    $output = "Berhasil membersihkan {$deleted} file log di storage/logs/*.log";
                    $msg = 'Semua file log sistem berhasil dikosongkan!';
                    break;

                // 4. Build Cache Production
                case 'build_cache':
                    Artisan::call('config:cache');
                    $out1 = Artisan::output();
                    Artisan::call('route:cache');
                    $out2 = Artisan::output();
                    Artisan::call('view:cache');
                    $out3 = Artisan::output();
                    $output = $out1 . "\n" . $out2 . "\n" . $out3;
                    $msg = 'Cache produksi (config, route, views) berhasil dibuat!';
                    break;

                // 5. Prune Expired Models
                case 'model_prune':
                    Artisan::call('model:prune');
                    $output = Artisan::output() ?: 'Pembersihan data expired selesai dieksekusi.';
                    $msg = 'Data donasi pending >7 hari & visitor >30 hari berhasil dibersihkan!';
                    break;

                // 6. Run Scheduler
                case 'schedule_run':
                    Artisan::call('schedule:run');
                    $output = Artisan::output() ?: 'Task scheduler selesai dijalankan.';
                    $msg = 'Jadwal otomatis (task scheduler) berhasil dipicu!';
                    break;

                default:
                    return back()->with('error', 'Aksi tidak dikenal.');
            }

            return back()->with([
                'success' => $msg,
                'output'  => trim($output) ?: 'Perintah selesai dieksekusi tanpa error.'
            ]);
        } catch (\Throwable $e) {
            return back()->with([
                'error'  => 'Terjadi kesalahan: ' . $e->getMessage(),
                'output' => $e->getTraceAsString()
            ]);
        }
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}