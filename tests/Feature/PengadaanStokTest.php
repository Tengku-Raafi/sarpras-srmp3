<?php

namespace Tests\Feature;

use App\Models\BarangLabel;
use App\Models\LaporanKerusakan;
use App\Models\PengadaanBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/**
 * Alur pengadaan (distribusi ke ruangan / area luar) dan kebenaran stok:
 * hapus pengadaan => unit kembali ke gudang asal & stok ikut kembali, tanpa menghitung unit rusak.
 */
class PengadaanStokTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    /** Ajukan lewat form sungguhan, lalu ubah statusnya. */
    private function ajukan($barang, $ruangan, int $jumlah, $gudang = null): PengadaanBarang
    {
        $this->post(route('pengadaan.store'), [
            'kategori_id' => $barang->kategori_id, 'barang_id' => $barang->id, 'ruangan_id' => $ruangan->id,
            'gudang_asal_id' => $gudang?->id, 'jumlah' => $jumlah, 'tanggal_pengadaan' => '2026-03-01',
        ])->assertSessionHasNoErrors();

        return PengadaanBarang::latest('id')->firstOrFail();
    }

    private function ubahStatus(PengadaanBarang $p, string $status)
    {
        return $this->patch(route('pengadaan.status', $p->id), ['status' => $status]);
    }

    private function laporkanRusakTotal(BarangLabel $label): void
    {
        $laporan = LaporanKerusakan::create([
            'kode_laporan' => 'LPR-UJI-' . $label->id, 'barang_id' => $label->barang_id, 'ruangan_id' => $label->ruangan_id,
            'barang_label_id' => $label->id, 'pelapor_id' => $this->guru()->id, 'deskripsi_kerusakan' => 'Patah',
            'jumlah_rusak' => 1, 'status' => 'menunggu', 'tanggal_lapor' => '2026-03-02',
        ]);

        $this->patch(route('laporan-kerusakan.rusak-total', $laporan->id), ['catatan_petugas' => 'Tidak bisa diperbaiki'])
            ->assertSessionHasNoErrors();
    }

    public function test_pengadaan_ke_area_luar_ditempatkan_saat_diproses(): void
    {
        $luar   = $this->ruangan('area_luar', 'OUT-TANDON', 'Area Tandon');
        $barang = $this->barang(5);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $luar, 3);
        $this->assertSame('diajukan', $p->status);
        $this->assertSame(5, (int) $barang->fresh()->jumlah);

        $this->ubahStatus($p, 'diproses');

        $this->assertSame(2, (int) $barang->fresh()->jumlah);
        $this->assertSame(3, BarangLabel::where('ruangan_id', $luar->id)->where('pengadaan_id', $p->id)->count());
    }

    public function test_pengadaan_melebihi_stok_ditolak(): void
    {
        $barang = $this->barang(2);
        $this->actingAs($this->admin());

        $this->post(route('pengadaan.store'), [
            'kategori_id' => $barang->kategori_id, 'barang_id' => $barang->id, 'ruangan_id' => $this->ruangan()->id,
            'jumlah' => 99, 'tanggal_pengadaan' => '2026-03-01',
        ])->assertSessionHasErrors('jumlah');

        $this->assertSame(0, PengadaanBarang::count());
    }

    public function test_hapus_pengadaan_mengembalikan_unit_ke_gudang_asal(): void
    {
        $gudang = $this->gudang('Gudang Utama');
        $luar   = $this->ruangan('area_luar', 'OUT-JEMUR', 'Area Jemuran');
        $barang = $this->barang(5, $gudang);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $luar, 3, $gudang);
        $this->ubahStatus($p, 'diproses');
        $this->assertSame(2, (int) $barang->fresh()->jumlah);

        $this->delete(route('pengadaan.destroy', $p->id));

        $this->assertDatabaseMissing('pengadaan_barangs', ['id' => $p->id]);
        $this->assertSame(5, (int) $barang->fresh()->jumlah);
        $this->assertSame(5, BarangLabel::where('barang_id', $barang->id)->where('gudang_id', $gudang->id)->whereNull('ruangan_id')->whereNull('pengadaan_id')->count());
    }

    public function test_hapus_pengadaan_yang_sudah_selesai_juga_mengembalikan_unit(): void
    {
        $gudang = $this->gudang();
        $kelas  = $this->ruangan('sekolah');
        $barang = $this->barang(4, $gudang);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $kelas, 2, $gudang);
        $this->ubahStatus($p, 'diproses');
        $this->ubahStatus($p, 'selesai');

        $this->delete(route('pengadaan.destroy', $p->id));

        $this->assertSame(4, (int) $barang->fresh()->jumlah);
        $this->assertSame(0, BarangLabel::where('barang_id', $barang->id)->whereNotNull('ruangan_id')->count());
    }

    public function test_hapus_pengadaan_tidak_mengembalikan_unit_rusak_ke_stok(): void
    {
        $luar   = $this->ruangan('area_luar', 'OUT-TANDON', 'Area Tandon');
        $barang = $this->barang(5);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $luar, 3);
        $this->ubahStatus($p, 'diproses');            // stok 5 -> 2
        $unit = BarangLabel::where('pengadaan_id', $p->id)->first();
        $this->laporkanRusakTotal($unit);             // 1 unit di tandon rusak total

        // Unit di ruangan sudah tidak masuk stok, jadi stok TIDAK boleh berkurang lagi.
        $this->assertSame(2, (int) $barang->fresh()->jumlah);

        $this->delete(route('pengadaan.destroy', $p->id));

        // 2 unit sehat kembali: 2 + 2 = 4. Unit rusak tetap di Gudang Barang Rusak.
        $this->assertSame(4, (int) $barang->fresh()->jumlah);
        $this->assertSame('rusak', $unit->fresh()->kondisi);
        $this->assertNull($unit->fresh()->ruangan_id);
        $this->assertSame(4, BarangLabel::where('barang_id', $barang->id)->where('kondisi', '!=', 'rusak')->whereNull('ruangan_id')->count());
    }

    public function test_batal_dari_diproses_konsisten_dengan_hapus(): void
    {
        $kelas  = $this->ruangan('sekolah');
        $barang = $this->barang(5);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $kelas, 3);
        $this->ubahStatus($p, 'diproses');
        $this->laporkanRusakTotal(BarangLabel::where('pengadaan_id', $p->id)->first());

        $this->ubahStatus($p, 'dibatalkan');

        $this->assertSame(4, (int) $barang->fresh()->jumlah);
        $this->assertSame('dibatalkan', $p->fresh()->status);
    }

    public function test_pengadaan_selesai_tidak_bisa_dibatalkan_hanya_dihapus(): void
    {
        $kelas  = $this->ruangan('sekolah');
        $barang = $this->barang(3);
        $this->actingAs($this->admin());

        $p = $this->ajukan($barang, $kelas, 2);
        $this->ubahStatus($p, 'diproses');
        $this->ubahStatus($p, 'selesai');

        $this->ubahStatus($p, 'dibatalkan')->assertSessionHas('error');

        $this->assertSame('selesai', $p->fresh()->status);
        $this->assertSame(1, (int) $barang->fresh()->jumlah);
    }

    public function test_guru_tidak_bisa_mengubah_atau_menghapus_pengadaan(): void
    {
        $p = $this->pengadaan($this->barang(3), $this->ruangan(), 1, 'diajukan');
        $this->actingAs($this->guru());

        $this->patch(route('pengadaan.status', $p->id), ['status' => 'diproses'])->assertForbidden();
        $this->delete(route('pengadaan.destroy', $p->id))->assertForbidden();
        $this->assertSame('diajukan', $p->fresh()->status);
    }
}
