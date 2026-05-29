<?php
// UNTUK LARAVEL 10 — ganti isi app/Http/Kernel.php yang ada
// Tambahkan 'role' => \App\Http\Middleware\RoleMiddleware::class
// ke dalam array $middlewareAliases (atau $routeMiddleware di versi lebih lama)

/*
    protected $middlewareAliases = [
        'auth'             => \App\Http\Middleware\Authenticate::class,
        'auth.basic'       => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session'     => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers'    => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can'              => \Illuminate\Auth\Middleware\Authorize::class,
        'guest'            => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive'     => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed'           => \App\Http\Middleware\ValidateSignature::class,
        'throttle'         => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified'         => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // TAMBAHKAN INI:
        'role'             => \App\Http\Middleware\RoleMiddleware::class,
    ];
*/

// Catatan: Untuk Laravel 11, gunakan bootstrap/app.php yang sudah disediakan.
// Untuk Laravel 10, tambahkan baris 'role' ke $middlewareAliases di Kernel.php.
