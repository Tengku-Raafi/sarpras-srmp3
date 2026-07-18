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
    ];

    // Ambil setting — selalu row pertama
    public static function get(): self
    {
        return self::firstOrCreate([], [
            'nama_sekolah' => 'Sekolah Rakyat Menengah Pertama 3',
            'singkatan'    => 'SRMP 3 Pekanbaru',
            'deskripsi'    => '-',
            'alamat'       => 'Pekanbaru, Riau',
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

    /**
     * Logo dalam bentuk base64 data-URI, khusus dipakai di PDF (dompdf).
     * Fetch logo lewat HTTP (asset()/Storage::url()) sering gagal karena
     * dompdf harus request ke server itu sendiri — embed base64 langsung
     * dari file di disk jauh lebih reliable untuk PDF.
     */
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

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}