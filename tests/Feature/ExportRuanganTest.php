<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/** Export DBR / DBL (pilihan: DBR saja, DBL saja, atau keduanya) dan tombol export di daftar ruangan. */
class ExportRuanganTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    private function bukaXlsx(TestResponse $response): Spreadsheet
    {
        $response->assertOk();
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        file_put_contents($tmp, $response->streamedContent());
        $sheet = IOFactory::load($tmp);
        @unlink($tmp);

        return $sheet;
    }

    /** Siapkan: 2 ruangan sekolah/asrama + 2 lokasi area luar. */
    private function siapkanRuangan(): void
    {
        $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $this->ruangan('asrama', 'ASR-A', 'Asrama A');
        $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $this->ruangan('area_luar', 'OUT-TANDON', 'Area Tandon');
    }

    public function test_dbr_saja_hanya_berisi_sekolah_dan_asrama(): void
    {
        $this->siapkanRuangan();

        $xlsx = $this->bukaXlsx($this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbr'])));

        $this->assertEqualsCanonicalizing(['Kelas A1', 'Asrama A'], $xlsx->getSheetNames());
        foreach ($xlsx->getAllSheets() as $sheet) {
            $this->assertSame('DAFTAR BARANG RUANGAN (DBR)', $sheet->getCell('A7')->getValue());
        }
    }

    public function test_dbl_saja_hanya_berisi_area_luar(): void
    {
        $this->siapkanRuangan();

        $xlsx = $this->bukaXlsx($this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbl'])));

        $this->assertEqualsCanonicalizing(['Halaman', 'Area Tandon'], $xlsx->getSheetNames());
        foreach ($xlsx->getAllSheets() as $sheet) {
            $this->assertSame('DAFTAR BARANG LUAR RUANGAN (DBL)', $sheet->getCell('A7')->getValue());
        }
    }

    public function test_dbr_dan_dbl_keduanya_dbr_lebih_dulu(): void
    {
        $this->siapkanRuangan();

        $xlsx = $this->bukaXlsx($this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'semua'])));

        $this->assertCount(4, $xlsx->getSheetNames());
        $judul = array_map(fn ($s) => $s->getCell('A7')->getValue(), $xlsx->getAllSheets());
        $this->assertSame(
            ['DAFTAR BARANG RUANGAN (DBR)', 'DAFTAR BARANG RUANGAN (DBR)', 'DAFTAR BARANG LUAR RUANGAN (DBL)', 'DAFTAR BARANG LUAR RUANGAN (DBL)'],
            $judul
        );
    }

    public function test_tanpa_pilihan_dokumen_hasilnya_keduanya(): void
    {
        $this->siapkanRuangan();

        $xlsx = $this->bukaXlsx($this->actingAs($this->admin())->get(route('ruangan.export.dbr.all')));

        $this->assertCount(4, $xlsx->getSheetNames());
    }

    public function test_nama_file_menyebut_jenis_dokumennya(): void
    {
        $this->siapkanRuangan();
        $this->actingAs($this->admin());

        $this->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbr']))->assertDownload('dbr_semua_' . date('Ymd') . '.xlsx');
        $this->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbl']))->assertDownload('dbl_semua_' . date('Ymd') . '.xlsx');
        $this->get(route('ruangan.export.dbr.all', ['dokumen' => 'semua']))->assertDownload('dbr-dbl_semua_' . date('Ymd') . '.xlsx');
    }

    public function test_dokumen_tidak_dikenal_ditolak(): void
    {
        $this->siapkanRuangan();

        $this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'xyz']))
            ->assertSessionHasErrors('dokumen');
    }

    public function test_dbl_tanpa_area_luar_memberi_pesan_bukan_file_kosong(): void
    {
        $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');

        $this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbl']))
            ->assertSessionHas('error');
    }

    public function test_dbr_tanpa_ruangan_sekolah_atau_asrama_memberi_pesan(): void
    {
        $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');

        $this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbr']))
            ->assertSessionHas('error');
    }

    public function test_pencarian_tidak_menembus_filter_dokumen(): void
    {
        // "K" cocok dengan kode KLS-A1 (sekolah) dan OUT-... (tidak), tapi DBL harus tetap area luar saja.
        $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $this->ruangan('area_luar', 'K-TANDON', 'Area Tandon');

        $xlsx = $this->bukaXlsx($this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbl', 'search' => 'K'])));

        $this->assertSame(['Area Tandon'], $xlsx->getSheetNames());
    }

    public function test_dbl_memuat_barang_yang_sudah_didistribusikan(): void
    {
        $luar   = $this->ruangan('area_luar', 'OUT-TANDON', 'Area Tandon');
        $barang = $this->barang(3);
        $this->pengadaan($barang, $luar, 2, 'selesai');

        $xlsx  = $this->bukaXlsx($this->actingAs($this->admin())
            ->get(route('ruangan.export.dbr.all', ['dokumen' => 'dbl'])));
        $teks = json_encode($xlsx->getSheetByName('Area Tandon')->toArray());

        $this->assertStringContainsString($barang->nama_barang, $teks);
    }

    public function test_export_satu_ruangan_dbr_atau_dbl_sesuai_jenis(): void
    {
        $kelas = $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $luar  = $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $this->actingAs($this->admin());

        $dbr = $this->bukaXlsx($this->get(route('ruangan.export.dbr', $kelas->id)));
        $dbl = $this->bukaXlsx($this->get(route('ruangan.export.dbr', $luar->id)));

        $this->assertSame('DAFTAR BARANG RUANGAN (DBR)', $dbr->getActiveSheet()->getCell('A7')->getValue());
        $this->assertSame('DAFTAR BARANG LUAR RUANGAN (DBL)', $dbl->getActiveSheet()->getCell('A7')->getValue());
    }

    public static function exportDaftar(): array
    {
        return [
            'Excel daftar ruangan' => ['ruangan.export.excel', 'spreadsheetml'],
            'PDF daftar ruangan'   => ['ruangan.export.pdf', 'pdf'],
        ];
    }

    #[DataProvider('exportDaftar')]
    public function test_export_daftar_ruangan_termasuk_area_luar(string $route, string $tipe): void
    {
        $this->siapkanRuangan();

        $res = $this->actingAs($this->admin())->get(route($route));

        $res->assertOk();
        $this->assertStringContainsString($tipe, $res->headers->get('content-type'));
    }

    // ── Tombol export di halaman daftar ruangan ──────────────────────────

    public function test_admin_melihat_excel_pdf_dan_dropdown_dbr_dbl(): void
    {
        $this->siapkanRuangan();

        $this->actingAs($this->admin())->get(route('ruangan.index'))
            ->assertOk()
            // Excel & PDF tetap tombol biasa
            ->assertSee(route('ruangan.export.excel'), false)
            ->assertSee(route('ruangan.export.pdf'), false)
            // DBR / DBL / gabungan ada di dalam satu dropdown
            ->assertSee('data-dbx', false)
            ->assertSee('DBR/DBL')
            ->assertSee('dokumen=dbr', false)
            ->assertSee('dokumen=dbl', false)
            ->assertSee('dokumen=semua', false)
            ->assertSee('Gabungan')
            // tombol "DBR Semua" lama & dropdown versi sebelumnya sudah tidak ada
            ->assertDontSee('DBR Semua')
            ->assertDontSee('export-dropdown', false);
    }

    public function test_guru_tidak_melihat_tombol_export(): void
    {
        $this->siapkanRuangan();

        $this->actingAs($this->guru())->get(route('ruangan.index'))
            ->assertOk()
            ->assertDontSee('data-dbx', false)
            ->assertDontSee('dokumen=dbl', false)
            ->assertDontSee(route('ruangan.export.excel'), false);
    }

    public function test_pencarian_di_daftar_ruangan_tidak_menembus_filter_jenis(): void
    {
        $this->ruangan('sekolah', 'KLS-A1', 'Kelas A1');
        $this->ruangan('area_luar', 'K-TANDON', 'Area Tandon');

        $this->actingAs($this->admin())
            ->get(route('ruangan.index', ['jenis' => 'sekolah', 'search' => 'K']))
            ->assertOk()
            ->assertSee('Kelas A1')
            ->assertDontSee('Area Tandon');
    }
}
