<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Satu kurung kurawal "}" berlebih di CSS membuat browser membuang aturan setelahnya tanpa pesan error.
 * Tes ini menjaga semua file CSS proyek tetap seimbang.
 */
class CssSeimbangTest extends TestCase
{
    public static function fileCss(): array
    {
        $daftar = [];
        foreach (glob(__DIR__ . '/../../public/css/*.css') as $file) {
            $daftar[basename($file)] = [$file];
        }

        return $daftar;
    }

    #[DataProvider('fileCss')]
    public function test_kurung_kurawal_css_seimbang(string $file): void
    {
        $css = preg_replace('~/\*.*?\*/~s', '', file_get_contents($file));
        $css = preg_replace('~"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'~', '""', $css); // abaikan isi string

        $dalam = 0;
        $baris = 1;
        foreach (str_split($css) as $ch) {
            if ($ch === "\n") {
                $baris++;
            } elseif ($ch === '{') {
                $dalam++;
            } elseif ($ch === '}') {
                $dalam--;
                $this->assertGreaterThanOrEqual(0, $dalam, basename($file) . ": ada '}' berlebih di sekitar baris {$baris}");
            }
        }

        $this->assertSame(0, $dalam, basename($file) . ": ada {$dalam} '{' yang belum ditutup");
    }
}
