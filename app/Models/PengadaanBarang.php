<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengadaanBarang extends Model
{
    protected $fillable = [
        'kode_pengadaan',
        'barang_id',
        'nama_barang',
        'kategori_id',
        'ruangan_id',
        'gudang_asal_id',
        'jumlah',
        'sumber_dana',
        'tanggal_pengadaan',
        'harga_satuan',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
        'harga_satuan'      => 'decimal:2',
    ];

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function gudangAsal()
    {
        return $this->belongsTo(Gudang::class, 'gudang_asal_id');
    }

    // Status Badge
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'diajukan'   => '<span class="badge-warning">DIAJUKAN</span>',
            'diproses'   => '<span class="badge-proses">DIPROSES</span>',
            'selesai'    => '<span class="badge-baik">SELESAI</span>',
            'dibatalkan' => '<span class="badge-rusak">DIBATALKAN</span>',
            default      => '<span class="badge-status">-</span>',
        };
    }

    // Generate Kode
    public static function generateKode(): string
    {
        // Pakai id terbesar: created_at bisa kembar (hasil bagi kamar), jadi latest() tidak pasti.
        $last = self::orderByDesc('id')->first();
        $num  = $last ? (int) substr(strrchr($last->kode_pengadaan, '-'), 1) + 1 : 1;

        do {
            $kode = 'PGA-' . date('Y') . '-' . str_pad((string) $num++, 3, '0', STR_PAD_LEFT);
        } while (self::where('kode_pengadaan', $kode)->exists());

        return $kode;
    }
}