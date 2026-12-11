<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Lempar admin ke halaman login Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menerima kiriman data dari Google setelah user pilih akun
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')->with('error', 'Gagal terhubung ke Google. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();

        // Cari apakah email Google ini terdaftar di tabel users admin
        $user = User::where('email', $email)->first();

        // JIKA TIDAK TERDAFTAR: Tolak demi keamanan!
        if (!$user) {
            return redirect()->route('login')->with('error', "Akses Ditolak! Akun Google ({$email}) tidak terdaftar sebagai admin.");
        }

        // JIKA TERDAFTAR: Hubungkan google_id jika belum ada, lalu login otomatis
        if (!$user->google_id) {
            $user->update([
                'google_id' => $googleUser->getId()
            ]);
        }

        // Login ke sistem
        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}