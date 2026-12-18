<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    protected $fillable = [
    'kode_laporan',
    'barang_id',
    'ruangan_id',
    'barang_label_id',
    'pelapor_id',
    'deskripsi_kerusakan',
    'jumlah_rusak',
    'foto',
    'foto_perbaikan',
    'status',
    'catatan_petugas',
    'tanggal_lapor',
    'tanggal_selesai',
    'dikonfirmasi_oleh',
    'dikonfirmasi_at',
];

    protected $casts = [
        'tanggal_lapor'   => 'date',
        'tanggal_selesai' => 'date',
        'dikonfirmasi_at' => 'datetime',
    ];

    // Status: menunggu, diproses, selesai, ditolak, ditunda
    public function barang()        { return $this->belongsTo(Barang::class, 'barang_id'); }
    public function ruangan()       { return $this->belongsTo(Ruangan::class, 'ruangan_id'); }
    public function barangLabel()   { return $this->belongsTo(BarangLabel::class, 'barang_label_id'); }
    public function pelapor()       { return $this->belongsTo(User::class, 'pelapor_id'); }
    public function konfirmator()   { return $this->belongsTo(User::class, 'dikonfirmasi_oleh'); }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->rusak_total) {
            return '<span class="badge-status badge-rusak">RUSAK TOTAL</span>';
        }

        return match($this->status) {
            'menunggu' => '<span class="badge-status" style="background:#FEF9C3;color:#854D0E">MENUNGGU</span>',
            'diproses' => '<span class="badge-status" style="background:#DBEAFE;color:#1E40AF">DIPROSES</span>',
            'selesai'  => '<span class="badge-status badge-baik">SELESAI</span>',
            'ditolak'  => '<span class="badge-status badge-rusak">DITOLAK</span>',
            'ditunda'  => '<span class="badge-status" style="background:#F3F4F6;color:#6B7280">DITUNDA</span>',
            default    => '<span class="badge-status">-</span>',
        };
    }

    public static function generateKode(): string
    {

        $last = self::orderBy('id', 'desc')->first();
        $num  = $last ? (intval(substr($last->kode_laporan, -3)) + 1) : 1;
        return 'LPR-' . date('Y') . '-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}