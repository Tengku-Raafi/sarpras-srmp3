<?php

namespace Tests\Feature;

use App\Models\Ruangan;
use App\Models\User;
use App\Support\RuanganDbrExcelBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuanganAreaLuarTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Petugas Sarpras', 'email' => 'petugas@srmp3.sch.id', 'password' => 'Lama1234',
            'role' => 'petugas_sarpras', 'nip' => '198001012005000001', 'no_hp' => '6281200000001',
        ]);
    }

    public function test_admin_bisa_menambah_ruangan_berjenis_area_luar(): void
    {
        $this->actingAs($this->admin())
            ->post(route('ruangan.store'), [
                'kode_ruangan' => 'OUT-TANDON',
                'nama_ruangan' => 'Area Tandon & Pompa',
                'jenis'        => 'area_luar',
            ])
            ->assertRedirect(route('ruangan.index'));

        $this->assertDatabaseHas('ruangans', ['kode_ruangan' => 'OUT-TANDON', 'jenis' => 'area_luar']);
    }

    public function test_jenis_ruangan_yang_tidak_dikenal_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('ruangan.store'), [
                'kode_ruangan' => 'XXX-1',
                'nama_ruangan' => 'Ruang Salah',
                'jenis'        => 'gudang',
            ])
            ->assertSessionHasErrors('jenis');

        $this->assertDatabaseMissing('ruangans', ['kode_ruangan' => 'XXX-1']);
    }

    public function test_label_jenis_ruangan(): void
    {
        $this->assertSame('Area Luar', (new Ruangan(['jenis' => 'area_luar']))->jenis_label);
        $this->assertSame('Sekolah', (new Ruangan(['jenis' => 'sekolah']))->jenis_label);
        $this->assertSame('Asrama', (new Ruangan(['jenis' => 'asrama']))->jenis_label);
    }

    public function test_export_area_luar_berjudul_dbl_dan_ruangan_biasa_tetap_dbr(): void
    {
        $luar  = Ruangan::create(['kode_ruangan' => 'OUT-HLM', 'nama_ruangan' => 'Halaman', 'jenis' => 'area_luar']);
        $kelas = Ruangan::create(['kode_ruangan' => 'KLS-A1', 'nama_ruangan' => 'Kelas A1', 'jenis' => 'sekolah']);

        $dbl = RuanganDbrExcelBuilder::build($luar, collect());
        $dbr = RuanganDbrExcelBuilder::build($kelas, collect());

        $this->assertSame('DAFTAR BARANG LUAR RUANGAN (DBL)', $dbl->getActiveSheet()->getCell('A7')->getValue());
        $this->assertSame('DAFTAR BARANG RUANGAN (DBR)', $dbr->getActiveSheet()->getCell('A7')->getValue());
    }
}
