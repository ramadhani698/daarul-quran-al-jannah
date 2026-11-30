<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pastikan user yang masuk adalah admin sebelum bisa akses area /admin.
 *
 * Menggunakan kolom boolean `is_admin` di tabel users, bukan role table
 * terpisah — alasannya: project ini hanya punya satu tipe admin, tidak ada
 * hierarki role. Kalau ke depan butuh multi-role, upgrade path-nya adalah
 * tambah tabel roles dan ganti pengecekan di sini.
 */
class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_admin) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
