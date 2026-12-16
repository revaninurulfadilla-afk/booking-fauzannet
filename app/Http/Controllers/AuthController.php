<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /** Halaman login (admin & owner). */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->beranda());
        }
        return view('auth.login');
    }

    /** Proses login. */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string|max:100',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Batasi percobaan: 5 kali per menit untuk kombinasi username + alamat IP
        $kunci = Str::lower($data['username']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        $berhasil = Auth::attempt(
            ['username' => $data['username'], 'password' => $data['password'], 'aktif' => 1],
            $request->boolean('ingat')
        );

        if (!$berhasil) {
            RateLimiter::hit($kunci, 60);
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();
        return redirect()->intended($this->beranda());
    }

    /** Logout. */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function beranda(): string
    {
        return Auth::user()->role === 'owner' ? route('owner.beranda') : route('admin.beranda');
    }
}