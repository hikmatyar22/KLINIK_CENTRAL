<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    private const DUMMY_HASH = '$2y$12$abcdefghijklmnopqrstuuABCDEFGHIJKLMNOPQRSTUVWXYZ01234';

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

        $userThrottleKey = 'login-user|'.mb_strtolower($data['username']).'|'.$request->ip();
        $ipThrottleKey = 'login-ip|'.$request->ip();

        if (RateLimiter::tooManyAttempts($userThrottleKey, 5) || RateLimiter::tooManyAttempts($ipThrottleKey, 20)) {
            $seconds = max(
                RateLimiter::availableIn($userThrottleKey),
                RateLimiter::availableIn($ipThrottleKey)
            );

            return back()
                ->with('retry_after', $seconds)
                ->withErrors(['password' => "Terlalu banyak percobaan masuk yang gagal. Silakan tunggu {$seconds} detik lalu coba lagi."])
                ->onlyInput('username');
        }

        foreach (['admin', 'dokter'] as $guard) {
            if (Auth::guard($guard)->attempt($data)) {
                RateLimiter::clear($userThrottleKey);
                RateLimiter::clear($ipThrottleKey);
                $request->session()->regenerate();

                return redirect()->route("$guard.dashboard")->with('success', 'Selamat datang kembali di Sistem Informasi Central Dental Care.');
            }
        }

        Hash::check($data['password'], self::DUMMY_HASH);
        RateLimiter::hit($userThrottleKey, 60);
        RateLimiter::hit($ipThrottleKey, 60);

        if (RateLimiter::tooManyAttempts($userThrottleKey, 5) || RateLimiter::tooManyAttempts($ipThrottleKey, 20)) {
            $seconds = max(
                RateLimiter::availableIn($userThrottleKey),
                RateLimiter::availableIn($ipThrottleKey)
            );

            return back()
                ->with('retry_after', $seconds)
                ->withErrors(['password' => "Terlalu banyak percobaan masuk yang gagal. Silakan tunggu {$seconds} detik lalu coba lagi."])
                ->onlyInput('username');
        }

        return back()
            ->withErrors(['password' => 'Username atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali dan coba lagi.'])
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
