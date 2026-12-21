<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = [
        'kode_ruangan', 'nama_ruangan', 'bangunan', 'jenis', 'kapasitas', 'keterangan'
    ];

    public const JENIS = [
        'sekolah'   => 'Sekolah',
        'asrama'    => 'Asrama',
        'area_luar' => 'Area Luar',
    ];

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? ucwords(str_replace('_', ' ', (string) $this->jenis));
    }

    // Daftar nama bangunan yang sudah diisi, untuk saran input dan menu export
    public static function daftarBangunan()
    {
        return self::whereNotNull('bangunan')->distinct()->orderBy('bangunan')->pluck('bangunan');
    }

    // Riwayat Distribusi
    public function pengadaan()
    {
        return $this->hasMany(PengadaanBarang::class);
    }
}