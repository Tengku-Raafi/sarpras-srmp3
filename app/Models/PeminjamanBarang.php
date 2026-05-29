<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanBarang extends Model
{
    protected $fillable = [
        'kode_peminjaman', 'peminjam_id', 'nama_kegiatan',
        'tanggal_pinjam', 'tanggal_kembali', 'status', 'catatan',
        'dikonfirmasi_oleh', 'dikonfirmasi_at'
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
        'dikonfirmasi_at' => 'datetime',
    ];

    public function peminjam()    { return $this->belongsTo(User::class, 'peminjam_id'); }
    public function items()       { return $this->hasMany(PeminjamanItem::class, 'peminjaman_id'); }
    public function konfirmator() { return $this->belongsTo(User::class, 'dikonfirmasi_oleh'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu'  => '<span class="badge badge-warning">MENUNGGU</span>',
            'disetujui' => '<span class="badge badge-proses">DISETUJUI</span>',
            'selesai'   => '<span class="badge badge-baik">SELESAI</span>',
            'ditolak'   => '<span class="badge badge-rusak">DITOLAK</span>',
            'batal'     => '<span class="badge badge-rusak">BATAL</span>',
            default     => '<span class="badge">-</span>',
        };
    }

    public static function generateKode(): string
    {
        $last = self::latest()->first();
        $num  = $last ? (intval(substr($last->kode_peminjaman, -3)) + 1) : 1;
        return 'PJM-' . date('Y') . '-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}