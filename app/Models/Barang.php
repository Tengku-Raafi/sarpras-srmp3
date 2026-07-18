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

    public function labels()
    {
        return $this->hasMany(BarangLabel::class)->orderBy('urutan');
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

        // Ambil SEMUA kode dengan prefix tahun ini, lalu cari angka terbesar
        // secara numerik (bukan urutan teks) — supaya nggak salah kalau ada
        // kode lama dengan jumlah digit beda (misal "BRG-2026-024" vs
        // "BRG-2026-0081"), yang kalau dibandingkan sebagai teks bisa salah urut.
        $maxNum = self::where('kode_barang', 'like', $prefix . '%')
            ->lockForUpdate()
            ->pluck('kode_barang')
            ->map(fn($kode) => (int) substr($kode, strrpos($kode, '-') + 1))
            ->max();

        $num = ($maxNum ?? 0) + 1;

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // ── Sinkron kondisi dari unit ─────────────────────────────
    // Kondisi utama barang mengikuti kondisi TERBURUK di antara semua
    // unitnya (rusak > perlu_perbaikan > baik), supaya kalau ada satu
    // unit aja yang rusak, itu nggak "ketutupan" di daftar/laporan.
    // Panggil ini setiap kali kondisi per-unit di-update.

    public function recalcKondisiFromLabels(): void
    {
        $kondisiUnit = $this->labels()->pluck('kondisi');
        if ($kondisiUnit->isEmpty()) {
            return;
        }

        foreach (['rusak', 'perlu_perbaikan', 'baik'] as $prioritas) {
            if ($kondisiUnit->contains($prioritas)) {
                $this->update(['kondisi' => $prioritas]);
                return;
            }
        }
    }

    public static function generateLabelDefault(string $namaBarang, string $namaMitra, string $tahun, int $urutan): string
    {
        $nama  = strtoupper(preg_replace('/\s+/', '', $namaBarang));
        $mitra = strtoupper(preg_replace('/\s+/', '', $namaMitra));
        $nomor = str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);

        return "{$nama}/{$mitra}/SRMP 3 PKU/{$tahun}/{$nomor}";
    }
}