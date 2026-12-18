<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'account.ready' => \App\Http\Middleware\EnsureAccountReady::class,
        ]);

        // Ganti password -> sesi di perangkat lain otomatis keluar
        $middleware->authenticateSessions();

        // Redirect ke dashboard kalau sudah login dan akses halaman guest
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');

        // Cegah browser kembali ke halaman form setelah submit
        $middleware->web(append: [
            \App\Http\Middleware\PreventBackHistory::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Foto/data melebihi post_max_size: tampilkan halaman yang jelas
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            // Session belum aktif di tahap ini, jadi pesan flash tidak akan tampil
            return response()->view('errors.413', [], 413);
        });
    })->create();