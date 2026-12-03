<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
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
        // Daftarkan alias middleware role untuk pembatasan akses pembina/siswa
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Arahkan user yang sudah login langsung ke dashboard sesuai rolenya
        $middleware->redirectUsersTo(function () {
            return auth()->user()->role === 'pembina'
                ? route('dashboard.pembina')
                : route('dashboard.siswa');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
