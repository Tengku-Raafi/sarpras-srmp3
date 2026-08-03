<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PreventBackHistory
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip StreamedResponse dan BinaryFileResponse (export Excel/PDF)
        if ($response instanceof StreamedResponse || $response instanceof BinaryFileResponse) {
            return $response;
        }

        // Header no-cache HANYA dipasang di halaman form (create/edit) —
        // itu titik yang perlu dicegah muncul lagi lewat tombol Back setelah
        // submit. Halaman lain (index/show/dashboard) dan semua asset statis
        // (CSS/JS/gambar) TETAP boleh di-cache browser, supaya perpindahan
        // menu terasa cepat alih-alih selalu memuat ulang dari nol.
        $path = $request->path();
        $isFormPage = str_ends_with($path, '/create')
            || str_ends_with($path, '/edit')
            || str_contains($path, '/create/')
            || preg_match('#/\d+/edit$#', $path);

        if ($isFormPage) {
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                     ->header('Pragma', 'no-cache')
                     ->header('Expires', '0');
        }

        return $response;
    }
}