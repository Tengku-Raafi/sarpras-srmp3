<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Ikon hanya logo: nama mitra tidak boleh ikut berubah.
    // Mengembalikan nama mitra yang sempat berganti menjadi nama jenis ikon
    // (mis. "Umum", "Pendidikan") ke nama aslinya, dan memberi ikon instansi/perusahaan
    // untuk mitra yang masih memakai ikon default lama.
    public function up(): void
    {
        $nama = [
            'bi-bank2'            => ['Biro Umum',  ['instansi pemerintah', 'umum', 'biro']],
            'bi-mortarboard-fill' => ['Pusdiklat',  ['pendidikan']],
            'bi-cone-striped'     => ['Kemen PU',   ['pekerjaan umum']],
            'bi-people-fill'      => ['Kemensos',   ['sosial']],
        ];

        foreach (DB::table('kategoris')->get() as $k) {
            $ikon = $k->ikon;
            $nama_sekarang = strtolower(trim($k->nama_kategori));

            if (isset($nama[$ikon]) && in_array($nama_sekarang, $nama[$ikon][1], true)) {
                $baru = $nama[$ikon][0];
                $dipakai = DB::table('kategoris')->where('nama_kategori', $baru)->where('id', '!=', $k->id)->exists();
                if (! $dipakai) {
                    DB::table('kategoris')->where('id', $k->id)->update(['nama_kategori' => $baru]);
                }
            }

            if ($ikon === 'bi-building-check' || empty($ikon)) {
                DB::table('kategoris')->where('id', $k->id)->update(['ikon' => 'bi-buildings-fill']);
            }
        }
    }

    public function down(): void
    {
        // tidak ada yang perlu dikembalikan
    }
};
