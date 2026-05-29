<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = [
        'kode_ruangan', 'nama_ruangan', 'jenis', 'kapasitas', 'keterangan'
    ];

    // Riwayat distribusi barang ke ruangan ini (via pengadaan selesai)
    public function pengadaan()
    {
        return $this->hasMany(PengadaanBarang::class);
    }
}