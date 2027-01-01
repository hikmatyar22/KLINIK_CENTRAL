<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:255',
        ], [
            'username.required' => 'Silakan isi username Anda terlebih dahulu.',
            'username.max' => 'Username terlalu panjang (maksimal 100 karakter).',
            'password.required' => 'Silakan masukkan kata sandi Anda terlebih dahulu.',
        ]);
        $data['username'] = trim($data['username']);

        $akunTerdaftar = Admin::where('username', $data['username'])->exists()
            || Dokter::where('username', $data['username'])->exists();

        $throttleKey = mb_strtolower($data['username']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $targetField = $akunTerdaftar ? 'password' : 'username';

            return back()
                ->with('retry_after', $seconds)
                ->withErrors([$targetField => "Terlalu banyak percobaan masuk yang gagal. Silakan tunggu {$seconds} detik lalu coba lagi."])
                ->onlyInput('username');
        }

        if (! $akunTerdaftar) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['username' => 'Username tidak ditemukan. Pastikan username yang Anda ketik sudah benar.'])
                ->onlyInput('username');
        }

        foreach (['admin', 'dokter'] as $guard) {
            if (Auth::guard($guard)->attempt($data)) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                return redirect()->route("$guard.dashboard")->with('success', 'Selamat datang kembali di Sistem Informasi Central Dental Care.');
            }
        }

        RateLimiter::hit($throttleKey, 60);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->with('retry_after', $seconds)
                ->withErrors(['password' => "Terlalu banyak percobaan masuk yang gagal. Silakan tunggu {$seconds} detik lalu coba lagi."])
                ->onlyInput('username');
        }

        return back()
            ->withErrors(['password' => 'Kata sandi yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.'])
            ->onlyInput('username');
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('dokter')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
