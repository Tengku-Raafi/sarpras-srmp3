<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $fillable = [
        'nama_gudang',
        'keterangan',
    ];

    public function labels()
    {
        return $this->hasMany(BarangLabel::class);
    }

    public function pengadaan()
    {
        return $this->hasMany(PengadaanBarang::class, 'gudang_asal_id');
    }
}