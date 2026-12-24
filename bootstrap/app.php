<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => RoleMiddleware::class]);
        // Vercel meneruskan permintaan lewat proxy; tanpa ini tautan dibuat sebagai http.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        // Pesan throttle ditampilkan di formulir login, bukan halaman kesalahan umum.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            return redirect()->back()
                ->withErrors(['email' => 'Terlalu banyak percobaan masuk. Coba lagi satu menit.'])
                ->withInput();
        });
    })->create();
