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
        return match ($this->kondisi) {
            'baik'            => '<span class="badge-baik">BAIK</span>',
            'perlu_perbaikan' => '<span class="badge-perbaikan">PERLU PERBAIKAN</span>',
            'rusak'           => '<span class="badge-rusak">RUSAK</span>',
            default           => '<span class="badge-status">-</span>',
        };
    }

    // ── Generate kode ─────────────────────────────────────────

    public static function generateKode(): string
    {
        $tahun  = date('Y');
        $prefix = "BRG-{$tahun}-";

        $last = self::where('kode_barang', 'like', $prefix . '%')
            ->orderBy('kode_barang', 'desc')
            ->first();

        $num = $last ? (intval(substr($last->kode_barang, strrpos($last->kode_barang, '-') + 1)) + 1) : 1;

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}