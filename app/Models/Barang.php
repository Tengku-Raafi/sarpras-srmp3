<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'kondisi',
        'jumlah',
        'tanggal_masuk',
        'harga_satuan',
        'merek',
        'nomor_seri',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga_satuan'  => 'decimal:2',
    ];

    // ── Relasi ────────────────────────────────────────────────

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function laporanKerusakan()
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function pengadaan()
    {
        return $this->hasMany(PengadaanBarang::class);
    }

    public function peminjamanItems()
    {
        return $this->hasMany(PeminjamanItem::class);
    }

    // ── Kondisi badge ─────────────────────────────────────────

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi) {
            'baik'            => '<span class="badge-baik">BAIK</span>',
            'perlu_perbaikan' => '<span class="badge-perbaikan">PERLU PERBAIKAN</span>',
            'rusak'           => '<span class="badge-rusak">RUSAK</span>',
            default           => '<span class="badge-status">-</span>',
        };
    }

    // ── Generate kode ─────────────────────────────────────────

    public static function generateKode(): string
    {
        $last = self::latest()->first();
        $num  = $last ? (intval(substr($last->kode_barang, -3)) + 1) : 1;
        return 'BRG-' . date('Y') . '-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}