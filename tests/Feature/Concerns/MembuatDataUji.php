<?php

namespace Tests\Feature\Concerns;

use App\Models\Barang;
use App\Models\BarangLabel;
use App\Models\Gudang;
use App\Models\Kategori;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use App\Models\User;

/**
 * Pembuat data uji yang dipakai bersama oleh semua tes fitur.
 * Setiap tes memakai database SQLite in-memory yang dibuat ulang (RefreshDatabase),
 * jadi data asli tidak pernah tersentuh.
 */
trait MembuatDataUji
{
    protected function buatUser(string $role = 'guru'): User
    {
        static $n = 0;
        $n++;

        return User::create([
            'name' => "Pengguna Uji {$n}", 'email' => "uji{$n}@srmp3.sch.id", 'password' => 'Lama1234',
            'role' => $role, 'nip' => '1980010120050' . str_pad((string) $n, 5, '0', STR_PAD_LEFT),
            'no_hp' => '62812' . str_pad((string) $n, 8, '0', STR_PAD_LEFT),
        ]);
    }

    protected function admin(): User
    {
        return $this->buatUser('petugas_sarpras');
    }

    protected function guru(): User
    {
        return $this->buatUser('guru');
    }

    protected function kategori(string $nama = 'Elektronik'): Kategori
    {
        return Kategori::firstOrCreate(['nama_kategori' => $nama]);
    }

    protected function gudang(string $nama = 'Gudang Utama'): Gudang
    {
        return Gudang::firstOrCreate(['nama_gudang' => $nama]);
    }

    protected function ruangan(string $jenis = 'sekolah', ?string $kode = null, ?string $nama = null): Ruangan
    {
        static $n = 0;
        $n++;

        return Ruangan::create([
            'kode_ruangan' => $kode ?? strtoupper(substr($jenis, 0, 3)) . "-{$n}",
            'nama_ruangan' => $nama ?? ucfirst(str_replace('_', ' ', $jenis)) . " {$n}",
            'jenis'        => $jenis,
        ]);
    }

    /** Barang dengan $jumlah stok dan unit (label) nganggur di gudang (atau tanpa gudang). */
    protected function barang(int $jumlah = 5, ?Gudang $gudang = null): Barang
    {
        static $n = 0;
        $n++;

        $barang = Barang::create([
            'kode_barang' => "BRG-{$n}", 'nama_barang' => "Barang Uji {$n}", 'kategori_id' => $this->kategori()->id,
            'kondisi' => 'baik', 'jumlah' => $jumlah, 'tanggal_masuk' => '2026-01-01',
        ]);

        for ($i = 1; $i <= $jumlah; $i++) {
            $barang->labels()->create([
                'urutan' => $i, 'kode_label' => "L-{$n}-{$i}", 'kondisi' => 'baik',
                'gudang_id' => $gudang?->id,
            ]);
        }

        return $barang;
    }

    /** Pengadaan langsung berstatus tertentu (tanpa lewat alur approve). Unit ikut ditempatkan bila diproses/selesai. */
    protected function pengadaan(Barang $barang, Ruangan $ruangan, int $jumlah = 2, string $status = 'selesai'): PengadaanBarang
    {
        static $n = 0;
        $n++;

        $p = PengadaanBarang::create([
            'kode_pengadaan' => "PGD-UJI-{$n}", 'barang_id' => $barang->id, 'nama_barang' => $barang->nama_barang,
            'kategori_id' => $barang->kategori_id, 'ruangan_id' => $ruangan->id, 'jumlah' => $jumlah,
            'tanggal_pengadaan' => '2026-02-01', 'status' => $status,
        ]);

        if (in_array($status, ['diproses', 'selesai'], true)) {
            BarangLabel::where('barang_id', $barang->id)->whereNull('ruangan_id')->where('kondisi', '!=', 'rusak')
                ->limit($jumlah)->get()
                ->each(fn ($l) => $l->update(['ruangan_id' => $ruangan->id, 'pengadaan_id' => $p->id]));
            $barang->decrement('jumlah', $jumlah);
        }

        return $p;
    }
}
