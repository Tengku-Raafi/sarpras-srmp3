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
        'nomor_label',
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

    // Nomor yang tercetak di stiker (beda dari urutan unit di dalam satu data barang)
    public function getNomorAttribute(): int
    {
        return (int) ($this->nomor_label ?? $this->urutan);
    }

    // Angka paling belakang pada kode label, null kalau tidak berakhiran /angka
    public static function nomorDariKode(string $kode): ?int
    {
        return preg_match('/\/(\d{1,9})\s*$/', $kode, $m) ? (int) $m[1] : null;
    }

    // Apakah kode label sudah dipakai unit lain (huruf besar/kecil dianggap sama)
    public static function kodeTerpakai(string $kode, ?int $kecualiId = null): bool
    {
        return self::whereRaw('LOWER(kode_label) = ?', [mb_strtolower($kode)])
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->exists();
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