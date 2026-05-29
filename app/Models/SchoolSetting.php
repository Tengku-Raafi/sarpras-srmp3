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
}