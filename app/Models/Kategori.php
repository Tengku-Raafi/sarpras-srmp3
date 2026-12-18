<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kategori extends Model {
    // Pilihan ikon mitra (Bootstrap Icons) beserta warnanya
    public const IKON = [
        'bi-buildings-fill' => ['label' => 'Mitra / Perusahaan', 'color' => '#0F766E'],
        'bi-bank2' => ['label' => 'Instansi Pemerintah', 'color' => '#3B82F6'],
        'bi-mortarboard-fill' => ['label' => 'Pendidikan', 'color' => '#10B981'],
        'bi-cone-striped' => ['label' => 'Pekerjaan Umum', 'color' => '#F59E0B'],
        'bi-people-fill' => ['label' => 'Sosial', 'color' => '#8B5CF6'],
        'bi-building-check' => ['label' => 'Umum', 'color' => '#6B7280'],
        'bi-hospital-fill' => ['label' => 'Kesehatan', 'color' => '#EF4444'],
        'bi-shop' => ['label' => 'Usaha / Koperasi', 'color' => '#EC4899'],
        'bi-truck' => ['label' => 'Logistik', 'color' => '#0EA5E9'],
        'bi-tools' => ['label' => 'Peralatan', 'color' => '#F97316'],
        'bi-lightning-charge-fill' => ['label' => 'Listrik / Energi', 'color' => '#EAB308'],
        'bi-droplet-fill' => ['label' => 'Air', 'color' => '#06B6D4'],
        'bi-book-fill' => ['label' => 'Buku / Perpustakaan', 'color' => '#14B8A6'],
        'bi-pc-display' => ['label' => 'Komputer / IT', 'color' => '#6366F1'],
        'bi-house-heart-fill' => ['label' => 'Asrama', 'color' => '#F43F5E'],
        'bi-shield-check' => ['label' => 'Keamanan', 'color' => '#475569'],
        'bi-briefcase-fill' => ['label' => 'Perusahaan', 'color' => '#92400E'],
        'bi-globe2' => ['label' => 'Lembaga / Internasional', 'color' => '#2563EB'],
        'bi-tree-fill' => ['label' => 'Lingkungan', 'color' => '#16A34A'],
        'bi-box-seam-fill' => ['label' => 'Hibah / Donasi', 'color' => '#A16207'],
        'bi-award-fill' => ['label' => 'Yayasan / Penghargaan', 'color' => '#C026D3'],
    ];
    public const IKON_DEFAULT = 'bi-buildings-fill';

    protected $fillable = ['nama_kategori', 'deskripsi', 'ikon'];
    public function barangs() { return $this->hasMany(Barang::class); }
    public function pengadaan() { return $this->hasMany(PengadaanBarang::class); }

    // ['icon' => 'bi-...', 'color' => '#...', 'label' => '...']
    public function getIkonInfoAttribute(): array
    {
        $icon = array_key_exists($this->ikon, self::IKON) ? $this->ikon : self::IKON_DEFAULT;
        return ['icon' => $icon] + self::IKON[$icon];
    }
}
