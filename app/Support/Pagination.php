<?php

namespace App\Support;

class Pagination
{
    /**
     * Jumlah data per halaman. Di HP (layar sempit, kartu tabel tinggi)
     * jumlahnya separuh dari laptop, mis. 10 → 5 dan 20 → 10.
     */
    public static function perPage(int $desktop = 10): int
    {
        return self::isMobile() ? max(1, intdiv($desktop, 2)) : $desktop;
    }

    public static function isMobile(): bool
    {
        $request = request();

        // Client hint modern (Chrome/Android): "?1" = perangkat mobile
        $hint = $request->header('Sec-CH-UA-Mobile');
        if ($hint !== null) {
            return trim($hint) === '?1';
        }

        // Tablet (iPad dll) tetap dianggap layar lebar
        return (bool) preg_match('/Mobi|iPhone|iPod|Android.+Mobile/i', (string) $request->userAgent());
    }
}
