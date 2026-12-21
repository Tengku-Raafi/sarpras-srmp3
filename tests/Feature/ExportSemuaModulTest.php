<?php

namespace Tests\Feature;

use App\Models\LaporanKerusakan;
use App\Models\PeminjamanBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/** Semua tombol export Excel/PDF di tiap modul: admin dapat file yang benar, guru ditolak. */
class ExportSemuaModulTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    public static function exportAdmin(): array
    {
        return [
            'Barang — Excel'            => ['barang.export.excel', 'spreadsheetml'],
            'Barang — PDF'              => ['barang.export.pdf', 'pdf'],
            'Pengadaan — Excel'         => ['pengadaan.excel', 'spreadsheetml'],
            'Pengadaan — PDF'           => ['pengadaan.pdf', 'pdf'],
            'Peminjaman — Excel'        => ['peminjaman.excel', 'spreadsheetml'],
            'Peminjaman — PDF'          => ['peminjaman.pdf', 'pdf'],
            'Laporan Kerusakan — Excel' => ['laporan-kerusakan.excel', 'spreadsheetml'],
            'Laporan Kerusakan — PDF'   => ['laporan-kerusakan.pdf', 'pdf'],
            'Laporan — Excel'           => ['laporan.excel', 'spreadsheetml'],
            'Laporan — PDF'             => ['laporan.pdf', 'pdf'],
        ];
    }

    private function isiData(): void
    {
        $guru   = $this->guru();
        $barang = $this->barang(5);
        $this->pengadaan($barang, $this->ruangan('area_luar', 'OUT-HLM', 'Halaman'), 2, 'selesai');

        $p = PeminjamanBarang::create([
            'kode_peminjaman' => 'PJM-EX1', 'peminjam_id' => $guru->id, 'nama_kegiatan' => 'Pramuka',
            'tanggal_pinjam' => now(), 'tanggal_kembali' => now()->addDay(), 'status' => 'disetujui',
        ]);
        $p->items()->create(['barang_id' => $barang->id, 'jumlah' => 1]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-EX1', 'barang_id' => $barang->id, 'pelapor_id' => $guru->id,
            'deskripsi_kerusakan' => 'Layar retak', 'jumlah_rusak' => 1, 'status' => 'menunggu', 'tanggal_lapor' => now(),
        ]);
    }

    #[DataProvider('exportAdmin')]
    public function test_admin_bisa_export_dan_mendapat_file_yang_benar(string $route, string $tipe): void
    {
        $this->isiData();

        $res = $this->actingAs($this->admin())->get(route($route));

        $res->assertOk();
        $this->assertStringContainsString($tipe, (string) $res->headers->get('content-type'));
    }

    #[DataProvider('exportAdmin')]
    public function test_admin_export_tetap_jalan_saat_data_kosong(string $route, string $tipe): void
    {
        $res = $this->actingAs($this->admin())->get(route($route));

        $this->assertLessThan(500, $res->getStatusCode(), "{$route} error 5xx saat data kosong");
    }

    #[DataProvider('exportAdmin')]
    public function test_guru_tidak_bisa_export_modul_admin(string $route, string $tipe): void
    {
        $this->isiData();

        $res = $this->actingAs($this->guru())->get(route($route));

        // PDF peminjaman & laporan kerusakan boleh diakses pemohon (cetak milik sendiri), sisanya wajib 403
        if (in_array($route, ['peminjaman.pdf', 'laporan-kerusakan.pdf'], true)) {
            $this->assertLessThan(500, $res->getStatusCode());
            return;
        }
        $res->assertForbidden();
    }
}
