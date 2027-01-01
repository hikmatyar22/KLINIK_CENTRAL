<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route(Auth::guard('admin')->check() ? 'admin.dashboard' : 'dokter.dashboard'));
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                if (Auth::guard('admin')->check() || Auth::guard('dokter')->check()) {
                    return back()
                        ->withInput($request->except(['password', '_token']))
                        ->with('error', 'Sesi halaman telah kedaluwarsa karena terlalu lama tidak aktif. Silakan kirim ulang formulir Anda.');
                }

                $username = trim((string) $request->input('username', ''));

                return redirect()->route('login')
                    ->withInput(['username' => $username])
                    ->withErrors([
                        'password' => 'Sesi halaman telah diperbarui karena tidak aktif terlalu lama. Silakan coba masuk kembali.',
                    ]);
            }

            return $response;
        });
    })->create();
