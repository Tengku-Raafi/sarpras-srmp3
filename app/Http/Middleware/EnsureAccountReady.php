<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Akun wajib punya NIP & nomor HP. Profil dan logout tetap bisa dibuka untuk melengkapinya. */
class EnsureAccountReady
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || $request->routeIs('profile.*', 'logout')) {
            return $next($request);
        }

        if (!$user->no_hp || !$user->nip) {
            return $this->tolak($request, redirect()->route('profile.edit')
                ->with('error', 'Lengkapi dulu NIP dan nomor HP Anda untuk melanjutkan.'));
        }

        return $next($request);
    }

    private function tolak(Request $request, $redirect): Response
    {
        return $request->expectsJson() ? response()->json(['message' => 'Lengkapi profil dulu.'], 403) : $redirect;
    }
}
