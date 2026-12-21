<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/** Keamanan export: DBR/DBL dan export rekap hanya untuk 3 peran admin. */
class KeamananExportTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    /** Satu-satunya export yang boleh dipakai pemohon (isinya dibatasi ke data miliknya sendiri). */
    private const EXPORT_PEMOHON = [
        'peminjaman.pdf', 'peminjaman.pdf.single', 'laporan-kerusakan.pdf', 'laporan-kerusakan.pdf.single',
    ];

    public static function peranPemohon(): array
    {
        return array_combine(User::PEMOHON_ROLES, array_map(fn ($r) => [$r], User::PEMOHON_ROLES));
    }

    public static function peranAdmin(): array
    {
        return array_combine(User::ADMIN_ROLES, array_map(fn ($r) => [$r], User::ADMIN_ROLES));
    }

    #[DataProvider('peranPemohon')]
    public function test_pemohon_tidak_bisa_export_dbr_dbl(string $peran): void
    {
        $kelas = $this->ruangan('sekolah');
        $luar  = $this->ruangan('area_luar');
        $this->actingAs($this->buatUser($peran));

        $this->get(route('ruangan.export.dbr', $kelas->id))->assertForbidden();
        $this->get(route('ruangan.export.dbr', $luar->id))->assertForbidden();
        $this->get(route('ruangan.export.dbr.all'))->assertForbidden();

        // detail ruangan tetap bisa dibuka, tetapi tanpa tombol export
        foreach ([$kelas, $luar] as $r) {
            $this->get(route('ruangan.show', $r->id))->assertOk()
                ->assertDontSee(route('ruangan.export.dbr', $r->id), false)
                ->assertDontSee('Export DB');
        }
    }

    #[DataProvider('peranAdmin')]
    public function test_admin_tetap_bisa_export_dbr(string $peran): void
    {
        $kelas = $this->ruangan('sekolah');
        $this->actingAs($this->buatUser($peran));

        $this->get(route('ruangan.show', $kelas->id))->assertOk()
            ->assertSee(route('ruangan.export.dbr', $kelas->id), false);
        $this->get(route('ruangan.export.dbr', $kelas->id))->assertOk()->assertDownload();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $kelas = $this->ruangan('sekolah');

        $this->get(route('ruangan.export.dbr', $kelas->id))->assertRedirect(route('login'));
    }

    /** Audit otomatis: rute export/cetak baru wajib dikunci untuk admin. */
    public function test_semua_rute_export_dikunci(): void
    {
        $bocor = [];
        foreach (Route::getRoutes()->getRoutes() as $r) {
            if (! preg_match('/export|excel|pdf|cetak/i', $r->uri() . ' ' . $r->getName())) {
                continue;
            }
            $wajib = in_array($r->getName(), self::EXPORT_PEMOHON, true) ? 'role:admin,pemohon' : 'role:admin';
            if (! in_array($wajib, $r->gatherMiddleware(), true)) {
                $bocor[] = $r->uri();
            }
        }

        $this->assertSame([], $bocor, 'Rute export tanpa kunci: ' . implode(', ', $bocor));
    }

    #[DataProvider('peranPemohon')]
    public function test_pemohon_tidak_bisa_mengunduh_pdf_milik_orang_lain(string $peran): void
    {
        $pemilik = $this->guru();
        $barang  = $this->barang(2);
        $p = \App\Models\PeminjamanBarang::create([
            'kode_peminjaman' => 'PJM-X1', 'peminjam_id' => $pemilik->id, 'nama_kegiatan' => 'Pramuka',
            'tanggal_pinjam' => now(), 'tanggal_kembali' => now()->addDay(), 'status' => 'menunggu',
        ]);
        $l = \App\Models\LaporanKerusakan::create([
            'kode_laporan' => 'LPR-X1', 'barang_id' => $barang->id, 'pelapor_id' => $pemilik->id,
            'deskripsi_kerusakan' => 'Rusak', 'jumlah_rusak' => 1, 'status' => 'menunggu', 'tanggal_lapor' => now(),
        ]);
        $this->actingAs($this->buatUser($peran));

        $this->get(route('peminjaman.pdf.single', $p->id))->assertForbidden();
        $this->get(route('laporan-kerusakan.pdf.single', $l->id))->assertForbidden();
    }
}
