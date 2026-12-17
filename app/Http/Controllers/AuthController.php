<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Batas percobaan login gagal per menit untuk satu email dari satu IP (PRD bagian 11). */
    public const MAKS_PERCOBAAN = 5;

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // RateLimiter dipakai langsung (bukan middleware throttle) supaya pesan batas
        // tampil di form login dan login yang berhasil tidak ikut dihitung.
        $kunci = Str::lower($request->input('email')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()
                ->with('error', "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik.")
                ->onlyInput('email');
        }

        if (! Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::hit($kunci, 60);

            return back()
                ->with('error', 'Email atau password salah.')
                ->onlyInput('email');
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
