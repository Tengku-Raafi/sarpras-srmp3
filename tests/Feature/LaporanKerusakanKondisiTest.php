<?php

namespace Tests\Feature;

use App\Models\BarangLabel;
use App\Models\LaporanKerusakan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/** Unit yang dilaporkan rusak langsung berstatus "perlu perbaikan", tanpa menunggu konfirmasi petugas. */
class LaporanKerusakanKondisiTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    /** Barang 3 unit, semuanya sudah ditempatkan di ruangan (pengadaan selesai). */
    private function siapkan(): array
    {
        $ruangan = $this->ruangan('area_luar', 'OUT-TANDON', 'Area Tandon');
        $barang  = $this->barang(3);
        $this->pengadaan($barang, $ruangan, 3, 'selesai');
        $unit = BarangLabel::where('barang_id', $barang->id)->orderBy('urutan')->get();

        return [$ruangan, $barang, $unit];
    }

    private function lapor($ruangan, $barang, array $labelIds)
    {
        return $this->post(route('pengajuan-laporan.store'), [
            'ruangan_id' => $ruangan->id, 'barang_id' => $barang->id,
            'barang_label_id' => $labelIds, 'deskripsi_kerusakan' => 'Bocor',
        ]);
    }

    public function test_unit_langsung_perlu_perbaikan_saat_dilaporkan(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());

        $this->lapor($ruangan, $barang, [$unit[0]->id])->assertSessionHasNoErrors();

        $laporan = LaporanKerusakan::firstOrFail();
        $this->assertSame('menunggu', $laporan->status);                          // belum dikonfirmasi petugas
        $this->assertSame('perlu_perbaikan', $unit[0]->fresh()->kondisi);          // tapi unit sudah ditandai
        $this->assertSame('baik', $unit[1]->fresh()->kondisi);                     // unit lain tidak ikut
        $this->assertSame('perlu_perbaikan', $barang->fresh()->kondisi);
    }

    public function test_melapor_beberapa_unit_sekaligus(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());

        $this->lapor($ruangan, $barang, [$unit[0]->id, $unit[2]->id]);

        $this->assertSame(2, LaporanKerusakan::count());
        $this->assertSame('perlu_perbaikan', $unit[0]->fresh()->kondisi);
        $this->assertSame('baik', $unit[1]->fresh()->kondisi);
        $this->assertSame('perlu_perbaikan', $unit[2]->fresh()->kondisi);
    }

    public function test_unit_tetap_di_ruangannya_dan_stok_tidak_berubah(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $stok = (int) $barang->fresh()->jumlah;
        $this->actingAs($this->guru());

        $this->lapor($ruangan, $barang, [$unit[0]->id]);

        $this->assertSame($ruangan->id, $unit[0]->fresh()->ruangan_id);
        $this->assertSame($stok, (int) $barang->fresh()->jumlah);
    }

    public function test_guru_menghapus_laporan_menunggu_unit_kembali_baik(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());
        $this->lapor($ruangan, $barang, [$unit[0]->id]);

        $this->delete(route('pengajuan-laporan.destroy', LaporanKerusakan::firstOrFail()->id));

        $this->assertSame(0, LaporanKerusakan::count());
        $this->assertSame('baik', $unit[0]->fresh()->kondisi);
        $this->assertSame('baik', $barang->fresh()->kondisi);
    }

    public function test_guru_mengganti_unit_pada_laporan(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        $laporan = LaporanKerusakan::firstOrFail();

        $this->put(route('pengajuan-laporan.update', $laporan->id), [
            'ruangan_id' => $ruangan->id, 'barang_id' => $barang->id,
            'barang_label_id' => [$unit[1]->id], 'deskripsi_kerusakan' => 'Bocor',
        ])->assertSessionHasNoErrors();

        $this->assertSame('baik', $unit[0]->fresh()->kondisi);
        $this->assertSame('perlu_perbaikan', $unit[1]->fresh()->kondisi);
    }

    public function test_dua_laporan_pada_unit_sama_tetap_perlu_perbaikan_sampai_semuanya_hilang(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $guru = $this->guru();
        $this->actingAs($guru);
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        [$pertama, $kedua] = LaporanKerusakan::orderBy('id')->get();

        $this->delete(route('pengajuan-laporan.destroy', $pertama->id));
        $this->assertSame('perlu_perbaikan', $unit[0]->fresh()->kondisi);   // laporan lain masih berjalan

        $this->delete(route('pengajuan-laporan.destroy', $kedua->id));
        $this->assertSame('baik', $unit[0]->fresh()->kondisi);
    }

    public function test_admin_menghapus_laporan_menunggu_unit_kembali_baik(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        $laporan = LaporanKerusakan::firstOrFail();

        $this->flushSession();
        $this->actingAs($this->admin());
        $this->delete(route('laporan-kerusakan.destroy', $laporan->id));

        $this->assertSame('baik', $unit[0]->fresh()->kondisi);
    }

    public function test_alur_petugas_setujui_tetap_perbaikan_lalu_selesai_baik(): void
    {
        Storage::fake('public');
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        $laporan = LaporanKerusakan::firstOrFail();

        $this->flushSession();
        $this->actingAs($this->admin());

        $this->patch(route('laporan-kerusakan.konfirmasi', $laporan->id), ['status' => 'diproses']);
        $this->assertSame('diproses', $laporan->fresh()->status);
        $this->assertSame('perlu_perbaikan', $unit[0]->fresh()->kondisi);

        $this->patch(route('laporan-kerusakan.selesai', $laporan->id), [
            'foto_perbaikan' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $laporan->fresh()->status);
        $this->assertSame('baik', $unit[0]->fresh()->kondisi);
        $this->assertSame('baik', $barang->fresh()->kondisi);
    }

    public function test_petugas_tolak_laporan_unit_jadi_rusak_dan_keluar_dari_ruangan(): void
    {
        [$ruangan, $barang, $unit] = $this->siapkan();
        $this->actingAs($this->guru());
        $this->lapor($ruangan, $barang, [$unit[0]->id]);
        $laporan = LaporanKerusakan::firstOrFail();

        $this->flushSession();
        $this->actingAs($this->admin());
        $this->patch(route('laporan-kerusakan.konfirmasi', $laporan->id), ['status' => 'ditolak', 'catatan_petugas' => 'Tidak bisa diperbaiki']);

        $this->assertSame('rusak', $unit[0]->fresh()->kondisi);
        $this->assertNull($unit[0]->fresh()->ruangan_id);
    }
}
