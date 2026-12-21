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

    // Relasi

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

    // Kondisi Badge
    public function getKondisiBadgeAttribute(): string
    {
        return match ($this->kondisi) {
            'baik'            => '<span class="badge-baik">BAIK</span>',
            'perlu_perbaikan' => '<span class="badge-perbaikan">PERLU PERBAIKAN</span>',
            'rusak'           => '<span class="badge-rusak">RUSAK</span>',
            default           => '<span class="badge-status">-</span>',
        };
    }

    // Generate Kode
    public static function generateKode(): string
    {
        $tahun  = date('Y');
        $prefix = "BRG-{$tahun}-";

        // Ambil Nomor Terbesar
        $maxNum = self::where('kode_barang', 'like', $prefix . '%')
            ->lockForUpdate()
            ->pluck('kode_barang')
            ->map(fn($kode) => (int) substr($kode, strrpos($kode, '-') + 1))
            ->max();

        $num = ($maxNum ?? 0) + 1;

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // Sinkron Kondisi Dari Unit
    public function recalcKondisiFromLabels(): void
    {
        $kondisiUnit = $this->labels()->pluck('kondisi');
        if ($kondisiUnit->isEmpty()) {
            return;
        }

        // Barang dianggap rusak hanya jika SEMUA unitnya rusak, supaya unit lain tetap bisa dipinjam
        if ($kondisiUnit->every(fn ($k) => $k === 'rusak')) {
            $this->update(['kondisi' => 'rusak']);
            return;
        }

        foreach (['perlu_perbaikan', 'baik'] as $prioritas) {
            if ($kondisiUnit->contains($prioritas)) {
                $this->update(['kondisi' => $prioritas]);
                return;
            }
        }
    }

    // Bagian depan label, sampai sebelum nomor
    public static function prefixLabel(string $namaBarang, string $namaMitra, string $tahun): string
    {
        $nama  = strtoupper(preg_replace('/\s+/', '', $namaBarang));
        $mitra = strtoupper(preg_replace('/\s+/', '', $namaMitra));

        return "{$nama}/{$mitra}/SRMP 3 PKU/{$tahun}/";
    }

    // Nomor terbesar yang sudah dipakai untuk nama + mitra + tahun yang sama
    public static function nomorTerakhir(string $prefix): int
    {
        $pola = '/^' . preg_quote($prefix, '/') . '(\d{1,9})$/iu';

        return (int) BarangLabel::where('kode_label', 'like', $prefix . '%')
            ->pluck('kode_label')
            ->map(fn ($kode) => preg_match($pola, $kode, $m) ? (int) $m[1] : 0)
            ->max();
    }

    public static function generateLabelDefault(string $namaBarang, string $namaMitra, string $tahun, int $urutan): string
    {
        $nama  = strtoupper(preg_replace('/\s+/', '', $namaBarang));
        $mitra = strtoupper(preg_replace('/\s+/', '', $namaMitra));
        $nomor = str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);

        return "{$nama}/{$mitra}/SRMP 3 PKU/{$tahun}/{$nomor}";
    }
}