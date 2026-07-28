<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aksi',
        'modul',
        'deskripsi',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat satu baris aktivitas. Dipanggil manual di controller pada titik
     * create/update/delete yang perlu tercatat (bukan otomatis via event/observer,
     * supaya jelas kapan sesuatu ikut tercatat dan kapan tidak).
     *
     * Contoh: ActivityLog::catat('created', 'Barang', "Menambahkan barang 'Laptop Siswa'");
     */
    public static function catat(string $aksi, string $modul, string $deskripsi): void
    {
        static::create([
            'user_id'    => auth()->id(),
            'aksi'       => $aksi,
            'modul'      => $modul,
            'deskripsi'  => $deskripsi,
            'created_at' => now(),
        ]);
    }

    public function getAksiBadgeAttribute(): string
    {
        return match ($this->aksi) {
            'created' => '<span class="badge-status" style="background:#EAFAF1;color:#1E8449"><i class="bi bi-plus-circle me-1"></i>Tambah</span>',
            'updated' => '<span class="badge-status" style="background:#EBF5FB;color:#1A5276"><i class="bi bi-pencil me-1"></i>Ubah</span>',
            'deleted' => '<span class="badge-status" style="background:#FDEDEC;color:#C0392B"><i class="bi bi-trash me-1"></i>Hapus</span>',
            default   => '<span class="badge-status" style="background:#F3F4F6;color:#374151">'.ucfirst($this->aksi).'</span>',
        };
    }
}