<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KembalikanAsrama extends Command
{
    protected $signature = 'sarpras:kembalikan-asrama';
    protected $description = 'Kembalikan ruangan asrama seperti sebelum dipecah per kamar';

    public function handle(): int
    {
        if (! $this->confirm('Sudah backup database?')) {
            return self::FAILURE;
        }

        $asli = [
            'ASR-PA'  => 'Asrama Putra',
            'ASR-PI1' => 'Asrama Putri 1',
            'ASR-PI2' => 'Asrama Putri 2',
            'ASR-GPI' => 'Asrama Guru Putri',
            'ASR-GPA' => 'Asrama Guru Putra',
        ];

        DB::transaction(function () use ($asli) {
            foreach ($asli as $kode => $nama) {
                // 1. Ruang Tengah kembali jadi nama asrama (ID tetap, isi tidak disentuh)
                DB::table('ruangans')->where('kode_ruangan', "$kode-RT")->update([
                    'kode_ruangan' => $kode,
                    'nama_ruangan' => $nama,
                    'bangunan'     => null,
                ]);
                $utama = DB::table('ruangans')->where('kode_ruangan', $kode)->value('id');
                if (! $utama) {
                    $this->warn("Ruangan $kode tidak ditemukan, dilewati.");
                    continue;
                }

                // 2. Isi kamar (kalau sudah ada yang dipindahkan) dikembalikan ke asrama, lalu kamar dihapus
                $kamar = DB::table('ruangans')
                    ->where('bangunan', $nama)
                    ->where(fn ($q) => $q->where('kode_ruangan', 'like', "$kode-K%")
                        ->orWhere('kode_ruangan', "$kode-WALI"))
                    ->pluck('id');

                foreach (['barang_labels', 'pengadaan_barangs', 'laporan_kerusakans'] as $tabel) {
                    if (Schema::hasColumn($tabel, 'ruangan_id')) {
                        DB::table($tabel)->whereIn('ruangan_id', $kamar)->update(['ruangan_id' => $utama]);
                    }
                }
                $hapus = DB::table('ruangans')->whereIn('id', $kamar)->delete();
                $this->line("$nama dikembalikan, $hapus kamar dihapus.");
            }
        });

        $this->info('Selesai. Total pengadaan: ' . DB::table('pengadaan_barangs')->count());

        return self::SUCCESS;
    }
}
