<?php

namespace Tests\Feature;

use App\Models\BarangLabel;
use App\Models\LaporanKerusakan;
use App\Models\PengadaanBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/** Perpindahan barang antar ruangan / area luar (menu Pengadaan, baris berstatus Selesai). */
class PerpindahanBarangTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    private function form(array $lebih = []): array
    {
        return array_merge(['tanggal_pindah' => '2026-12-21'], $lebih);
    }

    public function test_ikon_pindah_hanya_muncul_di_baris_selesai(): void
    {
        $barang   = $this->barang(5);
        $selesai  = $this->pengadaan($barang, $this->ruangan(), 2, 'selesai');
        $diajukan = $this->pengadaan($barang, $this->ruangan(), 1, 'diajukan');

        $this->actingAs($this->admin())->get(route('pengadaan.index'))
            ->assertOk()
            ->assertSee(route('pengadaan.pindah', $selesai->id), false)
            ->assertDontSee(route('pengadaan.pindah', $diajukan->id), false);
    }

    public function test_tombol_pindah_ada_di_halaman_detail_pengadaan_selesai(): void
    {
        $p = $this->pengadaan($this->barang(3), $this->ruangan(), 1, 'selesai');

        $this->actingAs($this->admin())->get(route('pengadaan.show', $p->id))
            ->assertOk()->assertSee(route('pengadaan.pindah', $p->id), false);
    }

    public function test_form_pindah_terbuka_dan_tidak_menawarkan_ruangan_yang_sama(): void
    {
        $asal   = $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $tujuan = $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $p      = $this->pengadaan($this->barang(4), $asal, 3, 'selesai');

        $this->actingAs($this->admin())->get(route('pengadaan.pindah', $p->id))
            ->assertOk()
            ->assertSee('Halaman')
            ->assertSee('Maksimal 3 unit')
            ->assertDontSee('data-val="' . $asal->id . '"', false);
    }

    public function test_pengadaan_yang_belum_selesai_tidak_bisa_dipindah(): void
    {
        $p = $this->pengadaan($this->barang(3), $this->ruangan(), 1, 'diajukan');
        $this->actingAs($this->admin());

        $this->get(route('pengadaan.pindah', $p->id))->assertRedirect(route('pengadaan.show', $p->id))->assertSessionHas('error');
        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $this->ruangan()->id, 'jumlah' => 1]))
            ->assertSessionHas('error');
    }

    public function test_pindah_semua_unit_mengalihkan_baris_pengadaan_tanpa_mengubah_stok(): void
    {
        $asal   = $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $tujuan = $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $barang = $this->barang(5);
        $p      = $this->pengadaan($barang, $asal, 3, 'selesai');       // stok 5 -> 2
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form([
            'ruangan_id' => $tujuan->id, 'jumlah' => 3, 'keterangan' => 'Dipakai di lapangan',
        ]))->assertRedirect(route('pengadaan.show', $p->id))->assertSessionHasNoErrors();

        $p->refresh();
        $this->assertSame($tujuan->id, $p->ruangan_id);
        $this->assertSame(3, (int) $p->jumlah);
        $this->assertSame(1, PengadaanBarang::count());                    // tidak ada baris baru
        $this->assertStringContainsString('Kelas A1', $p->keterangan);
        $this->assertStringContainsString('Halaman', $p->keterangan);
        $this->assertSame(3, BarangLabel::where('ruangan_id', $tujuan->id)->where('pengadaan_id', $p->id)->count());
        $this->assertSame(0, BarangLabel::where('ruangan_id', $asal->id)->count());
        $this->assertSame(2, (int) $barang->fresh()->jumlah);              // stok tidak berubah
    }

    public function test_pindah_sebagian_memecah_pengadaan_jadi_dua_baris(): void
    {
        $asal   = $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $tujuan = $this->ruangan('asrama', 'ASR-A', 'Asrama A');
        $barang = $this->barang(5);
        $p      = $this->pengadaan($barang, $asal, 4, 'selesai');       // stok 5 -> 1
        $this->actingAs($this->admin());

        $res = $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 1]));

        $baru = PengadaanBarang::where('ruangan_id', $tujuan->id)->firstOrFail();
        $res->assertRedirect(route('pengadaan.show', $baru->id));

        $this->assertSame(3, (int) $p->fresh()->jumlah);                   // baris lama berkurang
        $this->assertSame($asal->id, $p->fresh()->ruangan_id);
        $this->assertSame(1, (int) $baru->jumlah);
        $this->assertSame('selesai', $baru->status);
        $this->assertNotSame($p->kode_pengadaan, $baru->kode_pengadaan);
        $this->assertStringContainsString($p->kode_pengadaan, $baru->keterangan);
        $this->assertSame(3, BarangLabel::where('pengadaan_id', $p->id)->where('ruangan_id', $asal->id)->count());
        $this->assertSame(1, BarangLabel::where('pengadaan_id', $baru->id)->where('ruangan_id', $tujuan->id)->count());
        $this->assertSame(1, (int) $barang->fresh()->jumlah);              // stok tidak berubah
    }

    public function test_hapus_baris_hasil_pecahan_mengembalikan_unit_dan_stok_dengan_benar(): void
    {
        $gudang = $this->gudang();
        $asal   = $this->ruangan('sekolah');
        $tujuan = $this->ruangan('area_luar');
        $barang = $this->barang(5, $gudang);
        $p      = $this->pengadaan($barang, $asal, 3, 'selesai');       // stok 5 -> 2
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 1]));
        $baru = PengadaanBarang::where('ruangan_id', $tujuan->id)->firstOrFail();

        $this->delete(route('pengadaan.destroy', $baru->id));

        $this->assertSame(3, (int) $barang->fresh()->jumlah);              // 2 + 1 unit kembali
        $this->assertSame(0, BarangLabel::where('ruangan_id', $tujuan->id)->count());
        $this->assertSame(2, BarangLabel::where('pengadaan_id', $p->id)->where('ruangan_id', $asal->id)->count());
    }

    public function test_jumlah_melebihi_unit_di_ruangan_ditolak(): void
    {
        $asal   = $this->ruangan();
        $tujuan = $this->ruangan();
        $p      = $this->pengadaan($this->barang(5), $asal, 2, 'selesai');
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 3]))
            ->assertSessionHasErrors('jumlah');

        $this->assertSame($asal->id, $p->fresh()->ruangan_id);
    }

    public function test_ruangan_tujuan_sama_atau_kosong_ditolak(): void
    {
        $asal = $this->ruangan();
        $p    = $this->pengadaan($this->barang(3), $asal, 2, 'selesai');
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $asal->id, 'jumlah' => 1]))
            ->assertSessionHasErrors('ruangan_id');
        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['jumlah' => 1]))
            ->assertSessionHasErrors('ruangan_id');
    }

    public function test_unit_rusak_total_tidak_ikut_dipindah(): void
    {
        $asal   = $this->ruangan();
        $tujuan = $this->ruangan();
        $barang = $this->barang(5);
        $p      = $this->pengadaan($barang, $asal, 3, 'selesai');
        $rusak  = BarangLabel::where('pengadaan_id', $p->id)->first();
        $rusak->update(['kondisi' => 'rusak', 'ruangan_id' => null]);       // seperti hasil "rusak total"
        $this->actingAs($this->admin());

        // hanya 2 unit yang masih di ruangan
        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 3]))
            ->assertSessionHasErrors('jumlah');

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 2]))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, BarangLabel::where('ruangan_id', $tujuan->id)->count());
        $this->assertNull($rusak->fresh()->ruangan_id);
        $this->assertSame('rusak', $rusak->fresh()->kondisi);
    }

    public function test_dbr_dan_dbl_mengikuti_perpindahan(): void
    {
        $kelas  = $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $luar   = $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $barang = $this->barang(3);
        $p      = $this->pengadaan($barang, $kelas, 2, 'selesai');
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $luar->id, 'jumlah' => 2]));

        $teks = function (string $dokumen, string $sheet) {
            $res = $this->get(route('ruangan.export.dbr.all', ['dokumen' => $dokumen]));
            $res->assertOk();
            $tmp = tempnam(sys_get_temp_dir(), 'x');
            file_put_contents($tmp, $res->streamedContent());
            $s = IOFactory::load($tmp)->getSheetByName($sheet);
            @unlink($tmp);
            return json_encode($s->toArray());
        };

        $this->assertStringContainsString($barang->nama_barang, $teks('dbl', 'Halaman'));
        $this->assertStringNotContainsString($barang->nama_barang, $teks('dbr', 'Kelas A1'));
    }

    public function test_guru_dan_tamu_tidak_bisa_memindahkan(): void
    {
        $p = $this->pengadaan($this->barang(3), $this->ruangan(), 1, 'selesai');
        $tujuan = $this->ruangan();

        $this->get(route('pengadaan.pindah', $p->id))->assertRedirect(route('login'));

        $this->actingAs($this->guru());
        $this->get(route('pengadaan.pindah', $p->id))->assertForbidden();
        $this->post(route('pengadaan.pindah.store', $p->id), $this->form(['ruangan_id' => $tujuan->id, 'jumlah' => 1]))->assertForbidden();
    }
}
