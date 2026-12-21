<?php

namespace App\Console\Commands;

use App\Models\Ruangan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PecahAsrama extends Command
{
    protected $signature = 'sarpras:pecah-asrama';
    protected $description = 'Daftarkan kamar tiap asrama; hanya mengubah data ruangan';

    public function handle(): int
    {
        $wali = ['WALI' => 'Kamar Wali Asrama'];
        $tengah = ['RT' => 'Ruang Tengah'];
        $kamar = fn (array $nomor) => collect($nomor)->mapWithKeys(fn ($n) => ["K{$n}" => "Kamar {$n}"])->all();

        // kode lama => [nama bangunan, daftar ruangan]
        $asrama = [
            'ASR-PA'  => ['Asrama Putra', $wali + $tengah + $kamar(['1A', '1B', 2, 3, 4, 5, 6, 7, 8])],
            'ASR-PI1' => ['Asrama Putri 1', $wali + $tengah + $kamar(range(1, 6))],
            'ASR-PI2' => ['Asrama Putri 2', $wali + $tengah + $kamar([7, 8, 9])],
            'ASR-GPI' => ['Asrama Guru Putri', $tengah + $kamar(range(1, 6))],
            'ASR-GPA' => ['Asrama Guru Putra', $tengah + $kamar(range(1, 6))],
        ];

        $total = array_sum(array_map(fn ($a) => count($a[1]), $asrama));
        if (!$this->confirm("Akan menyiapkan {$total} ruangan asrama. Sudah backup database?")) {
            return self::FAILURE;
        }

        DB::transaction(function () use ($asrama) {
            foreach ($asrama as $kodeLama => [$bangunan, $daftar]) {
                // Data lama dijadikan Ruang Tengah, id tetap sehingga barangnya tidak berpindah
                Ruangan::where('kode_ruangan', $kodeLama)->first()?->update([
                    'kode_ruangan' => "{$kodeLama}-RT",
                    'nama_ruangan' => 'Ruang Tengah',
                    'bangunan'     => $bangunan,
                    'jenis'        => 'asrama',
                ]);

                foreach ($daftar as $akhiran => $nama) {
                    Ruangan::firstOrCreate(
                        ['kode_ruangan' => "{$kodeLama}-{$akhiran}"],
                        ['nama_ruangan' => $nama, 'bangunan' => $bangunan, 'jenis' => 'asrama']
                    );
                }
            }
        });

        $this->info('Selesai. Ruangan yang punya bangunan: ' . Ruangan::whereNotNull('bangunan')->count());

        return self::SUCCESS;
    }
}
