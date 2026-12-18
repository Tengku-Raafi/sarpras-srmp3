<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\NamaOrang;
use Illuminate\Console\Command;

/**
 * Merapikan nama pengguna yang SUDAH ada di database.
 *
 *   php artisan users:rapikan-nama          -> hanya menampilkan rencana (aman)
 *   php artisan users:rapikan-nama --apply  -> benar-benar menyimpan perubahan
 *
 * Yang dirapikan otomatis: huruf besar/kecil, spasi, dan gelar/sapaan dibuang
 * ("Deny Solihin, S.Pd., Gr." -> "Deny Solihin", "RAHMAT FAUZAN" -> "Rahmat Fauzan").
 * Yang TIDAK diubah otomatis: nama yang berisi jabatan (mis. "Guru TIK"). Sistem tidak
 * bisa menebak nama aslinya, jadi daftarnya ditampilkan (lengkap dengan email) untuk
 * diperbaiki manual lewat menu Pengguna.
 */
class RapikanNamaPengguna extends Command
{
    protected $signature   = 'users:rapikan-nama {--apply : Simpan perubahan (tanpa opsi ini hanya simulasi)}';
    protected $description = 'Seragamkan nama pengguna lama (buang gelar, rapikan huruf) dan tandai nama yang berisi jabatan';

    public function handle(): int
    {
        $apply   = (bool) $this->option('apply');
        $diubah  = [];
        $manual  = [];

        foreach (User::orderBy('id')->get() as $user) {
            $asli = $user->getRawOriginal('name');

            $rapi = NamaOrang::bersihkan($asli);

            if (($pesan = NamaOrang::cekKesalahan($rapi)) !== null) {
                $manual[] = [$user->id, $asli, $user->email, $pesan];
                continue;
            }

            if ($rapi !== $asli) {
                $diubah[] = [$user->id, $asli, $rapi];
                if ($apply) {
                    $user->forceFill(['name' => $rapi])->saveQuietly();
                }
            }
        }

        $this->info(($apply ? 'Diubah' : 'Akan diubah') . ': ' . count($diubah) . ' nama');
        if ($diubah) {
            $this->table(['ID', 'Sebelum', 'Sesudah'], $diubah);
        }

        $this->warn('Perlu diperbaiki manual (berisi jabatan/bukan nama): ' . count($manual) . ' nama');
        if ($manual) {
            $this->table(['ID', 'Nama sekarang', 'Email', 'Masalah'], $manual);
        }

        if (!$apply && $diubah) {
            $this->line('Ini hanya simulasi. Jalankan dengan --apply untuk menyimpan.');
        }

        return self::SUCCESS;
    }
}
