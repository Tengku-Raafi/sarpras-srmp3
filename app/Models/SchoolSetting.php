<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'singkatan',
        'deskripsi',
        'logo',
        'alamat',
        'email',
        'telepon',
        'nama_kepsek',
        'nip_kepsek',
    ];

    // Ambil setting — selalu row pertama
    public static function get(): self
    {
        return self::firstOrCreate([], [
            'nama_sekolah' => 'Sekolah Rakyat Menengah Pertama 3',
            'singkatan'    => 'SRMP 3 Pekanbaru',
            'deskripsi'    => '-',
            'alamat'       => 'Pekanbaru, Riau',
            'nama_kepsek'  => 'Jeni Pebrianto, S.Pd., M.Pd',
            'nip_kepsek'   => '198702012010011003',
        ]);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return str_starts_with($this->logo, 'img/')
                ? asset($this->logo)
                : \Illuminate\Support\Facades\Storage::disk('public')->url($this->logo);
        }

        return asset('img/Logo SRMP 3.png');
    }
    
    public function getLogoDataUriAttribute(): ?string
    {
        $path = null;

        if ($this->logo) {
            $path = str_starts_with($this->logo, 'img/')
                ? public_path($this->logo)
                : \Illuminate\Support\Facades\Storage::disk('public')->path($this->logo);
        } else {
            $path = public_path('img/Logo SRMP 3.png');
        }

        if (! $path || ! is_file($path)) {
            return null;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'gif'         => 'image/gif',
            'webp'        => 'image/webp',
            default       => 'image/png',
        };

        $isi = file_get_contents($path);

        // Untuk surat PDF: ratakan ke latar putih (sudut transparan jadi hitam di PDF)
        // dan buang ruang putih di tepi supaya logo tampil penuh.
        if ($bersih = $this->logoBersih($isi)) {
            return 'data:image/png;base64,' . base64_encode($bersih);
        }

        return 'data:' . $mime . ';base64,' . base64_encode($isi);
    }

    private function logoBersih(string $biner): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $src = @imagecreatefromstring($biner);
        if (! $src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);

        $img = imagecreatetruecolor($w, $h);
        imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255));
        imagealphablending($img, true);
        imagecopy($img, $src, 0, 0, 0, 0, $w, $h);
        imagedestroy($src);

        // Cari tepi gambar yang bukan putih
        $minX = $w; $minY = $h; $maxX = -1; $maxY = -1;
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($img, $x, $y);
                if ((($c >> 16) & 255) < 235 || (($c >> 8) & 255) < 235 || ($c & 255) < 235) {
                    if ($x < $minX) $minX = $x;
                    if ($x > $maxX) $maxX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($y > $maxY) $maxY = $y;
                }
            }
        }

        $hasil = $img;
        if ($maxX >= $minX && $maxY >= $minY) {
            $pad = 4;
            $x0 = max(0, $minX - $pad);
            $y0 = max(0, $minY - $pad);
            $cw = min($w, $maxX + $pad + 1) - $x0;
            $ch = min($h, $maxY + $pad + 1) - $y0;
            $crop = imagecrop($img, ['x' => $x0, 'y' => $y0, 'width' => $cw, 'height' => $ch]);
            if ($crop) {
                $hasil = $crop;
            }
        }

        ob_start();
        imagepng($hasil);
        $png = ob_get_clean();

        return $png ?: null;
    }
}