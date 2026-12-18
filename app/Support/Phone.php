<?php

namespace App\Support;

/** Normalisasi nomor HP Indonesia ke format 628xxxxxxxx. */
class Phone
{
    public static function normalize(?string $raw): ?string
    {
        if ($raw === null) return null;
        $n = preg_replace('/[^\d+]/', '', trim($raw));
        if ($n === '' || $n === null) return null;

        $n = ltrim($n, '+');
        if (str_starts_with($n, '08'))      $n = '62' . substr($n, 1);
        elseif (str_starts_with($n, '8'))   $n = '62' . $n;
        elseif (str_starts_with($n, '620')) $n = '62' . substr($n, 3);

        return self::isValid($n) ? $n : null;
    }

    /** Nomor seluler Indonesia: 628 + 8–11 digit. */
    public static function isValid(?string $n): bool
    {
        return $n !== null && (bool) preg_match('/^628\d{8,11}$/', $n);
    }

    /** 6281234567890 -> 0812-xxxx-7890 (untuk ditampilkan tanpa membocorkan nomor penuh) */
    public static function mask(?string $n): string
    {
        if (!$n || strlen($n) < 8) return '-';
        return '+' . substr($n, 0, 4) . str_repeat('•', max(strlen($n) - 8, 3)) . substr($n, -4);
    }
}
