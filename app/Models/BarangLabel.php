<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangLabel extends Model
{
    protected $fillable = [
        'barang_id',
        'ruangan_id',
        'pengadaan_id',
        'urutan',
        'kode_label',
        'kondisi',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function pengadaan()
    {
        return $this->belongsTo(PengadaanBarang::class, 'pengadaan_id');
    }
}