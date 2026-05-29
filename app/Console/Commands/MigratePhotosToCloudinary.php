<?php

namespace App\Console\Commands;

use App\Models\LaporanKerusakan;
use App\Services\CloudinaryService;
use Illuminate\Console\Command;

class MigratePhotosToCloudinary extends Command
{
    protected $signature   = 'migrate:photos-to-cloudinary';
    protected $description = 'Migrasi foto laporan kerusakan dari storage lokal ke Cloudinary';

    public function handle()
    {
        $cloudinary = new CloudinaryService();

        $laporans = LaporanKerusakan::whereNotNull('foto')
            ->orWhereNotNull('foto_perbaikan')
            ->get();

        $this->info("Ditemukan {$laporans->count()} laporan dengan foto.");
        $this->newLine();

        $berhasil = 0;
        $gagal    = 0;

        foreach ($laporans as $laporan) {

            // ── Foto kerusakan ──
            if ($laporan->foto && !str_starts_with($laporan->foto, 'http')) {
                $localPath = storage_path('app/public/' . $laporan->foto);

                if (file_exists($localPath)) {
                    try {
                        $laporan->foto = $cloudinary->upload($localPath, 'kerusakan');
                        $this->line("  ✓ Foto kerusakan [{$laporan->kode_laporan}]");
                        $berhasil++;
                    } catch (\Exception $e) {
                        $this->error("  ✗ Gagal [{$laporan->kode_laporan}]: {$e->getMessage()}");
                        $gagal++;
                    }
                } else {
                    $this->warn("  ⚠ File tidak ada: {$localPath}");
                    $laporan->foto = null;
                }
            }

            // ── Foto perbaikan ──
            if ($laporan->foto_perbaikan && !str_starts_with($laporan->foto_perbaikan, 'http')) {
                $localPath = storage_path('app/public/' . $laporan->foto_perbaikan);

                if (file_exists($localPath)) {
                    try {
                        $laporan->foto_perbaikan = $cloudinary->upload($localPath, 'perbaikan');
                        $this->line("  ✓ Foto perbaikan [{$laporan->kode_laporan}]");
                        $berhasil++;
                    } catch (\Exception $e) {
                        $this->error("  ✗ Gagal perbaikan [{$laporan->kode_laporan}]: {$e->getMessage()}");
                        $gagal++;
                    }
                } else {
                    $this->warn("  ⚠ File tidak ada: {$localPath}");
                    $laporan->foto_perbaikan = null;
                }
            }

            $laporan->save();
        }

        $this->newLine();
        $this->info("Selesai! Berhasil: {$berhasil} | Gagal: {$gagal}");

        if ($gagal === 0) {
            $this->info("Semua foto berhasil dimigrasi. Aman untuk deploy.");
        }
    }
}