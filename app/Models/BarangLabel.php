<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangLabel extends Model
{
    protected $fillable = [
        'barang_id',
        'gudang_id',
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

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function pengadaan()
    {
        return $this->belongsTo(PengadaanBarang::class, 'pengadaan_id');
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match ($this->kondisi) {
            'baik'            => '<span class="badge-baik">BAIK</span>',
            'perlu_perbaikan' => '<span class="badge-perbaikan">PERLU PERBAIKAN</span>',
            'rusak'           => '<span class="badge-rusak">RUSAK</span>',
            default           => '<span class="badge-status">-</span>',
        };
    }
}