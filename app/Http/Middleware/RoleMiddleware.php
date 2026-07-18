<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Route boleh pakai alias grup 'admin' atau 'pemohon' (bukan cuma nama role
        // spesifik), supaya route yang permission-nya untuk seluruh tingkat admin
        // (petugas_sarpras, wakil_kepala, administrator) atau seluruh tingkat pemohon
        // (guru, wali, staff) tidak perlu menyebut satu-satu nama role-nya.
        $allowed = [];
        foreach ($roles as $r) {
            if ($r === 'admin') {
                $allowed = array_merge($allowed, User::ADMIN_ROLES);
            } elseif ($r === 'pemohon') {
                $allowed = array_merge($allowed, User::PEMOHON_ROLES);
            } else {
                $allowed[] = $r;
            }
        }

        if (!in_array(auth()->user()->role, $allowed, true)) {
            abort(403, 'Akses tidak diizinkan.');
        }

        return $next($request);
    }
}