<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanItem extends Model
{
    protected $fillable = [
        'peminjaman_id', 'barang_id', 'jumlah', 'kondisi_kembali'
    ];

    public function peminjaman() { return $this->belongsTo(PeminjamanBarang::class, 'peminjaman_id'); }
    public function barang()     { return $this->belongsTo(Barang::class, 'barang_id'); }
}