<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->isSuccessful() && !$request->ajax()) {
            $this->logVisitor($request);
        }

        return $response;
    }

    protected function logVisitor(Request $request): void
    {

        // 1. Abaikan jika:
        // - Admin sedang login
        // - ATAU browser ini pernah dipakai login admin sebelumnya (ada cookie khusus)
        // - ATAU sedang akses dashboard/admin/login
        if (
            auth()->check() ||
            $request->hasCookie('is_admin_device') || // <-- Browser tetap kebal walau sudah logout!
            $request->is('dashboard*') ||
            $request->is('admin*') ||
            $request->is('login*') ||
            $request->is('register*') ||
            $request->is('profile*') ||
            $request->is('up') ||
            $request->is('storage*')
        ) {
            // Kalau admin lagi aktif, otomatis perpanjang/tanam cookie penanda (berlaku 1 tahun)
            if (auth()->check() && !$request->hasCookie('is_admin_device')) {
                cookie()->queue(cookie()->forever('is_admin_device', '1'));
            }

            return;
        }
        
        $path = $request->path();

        $userAgent = $request->userAgent() ?? '';

        // 2. Filter bot / crawler umum
        $botPatterns = ['bot', 'crawl', 'slurp', 'spider', 'mediapartners', 'lighthouse', 'curl'];
        foreach ($botPatterns as $pattern) {
            if (stripos($userAgent, $pattern) !== false) {
                return;
            }
        }

        // 3. Deteksi tipe perangkat
        $device = 'desktop';
        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) {
            $device = 'tablet';
        } elseif (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|iphone)/i', $userAgent)) {
            $device = 'mobile';
        }

        // 4. Bersihkan Referer
        $referer = $request->header('referer');
        $cleanReferer = null;
        if ($referer) {
            $parsed = parse_url($referer, PHP_URL_HOST);
            if ($parsed && $parsed !== $request->getHost()) {
                $cleanReferer = $parsed;
            }
        }

        // 5. Deteksi Lokasi dari IP (Dengan Cache & Timeout 1 detik)
        $ip = $request->ip();
        $location = $this->resolveLocation($ip);

        // 6. Simpan ke database
        try {
            Visitor::create([
                'session_id' => $request->session()->getId(),
                'ip_address' => $ip,
                'url'        => '/' . ltrim($path, '/'),
                'device'     => $device,
                'referer'    => $cleanReferer,
                'city'       => $location['city'] ?? null,
                'region'     => $location['region'] ?? null,
                'country'    => $location['country'] ?? null,
                'user_agent' => substr($userAgent, 0, 500),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Dapatkan kota & provinsi dari IP menggunakan cache 1 bulan
     */
    protected function resolveLocation(?string $ip): array
    {
        // Jangan cek IP localhost / private
        if (!$ip || in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return ['city' => 'Localhost', 'region' => 'Development', 'country' => 'ID'];
        }

        return Cache::remember("geoip_{$ip}", now()->addMonth(), function () use ($ip) {
            try {
                // Endpoint gratis ip-api.com (timeout 1 detik agar tidak bikin web lemot)
                $res = Http::timeout(1)->get("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city");
                if ($res->successful() && $res->json('status') === 'success') {
                    return [
                        'city'    => $res->json('city'),
                        'region'  => $res->json('regionName'),
                        'country' => $res->json('country'),
                    ];
                }
            } catch (\Throwable $e) {
                // Abaikan error koneksi agar user tidak terganggu
            }

            return ['city' => null, 'region' => null, 'country' => null];
        });
    }
}