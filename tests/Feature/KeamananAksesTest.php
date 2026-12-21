<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\PeminjamanBarang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/**
 * Keamanan akses: siapa boleh apa.
 *  1. Audit otomatis seluruh rute (tidak ada rute baru yang lupa dikunci).
 *  2. Peran non-admin ditolak di aksi tulis (tambah/ubah/hapus).
 *  3. Pengguna tidak bisa mengintip/mengubah data milik pengguna lain (IDOR).
 *  4. Tidak bisa menaikkan peran sendiri.
 *  5. Teks pengguna ditampilkan aman (XSS).
 */
class KeamananAksesTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    // ── 1. Audit rute ────────────────────────────────────────────────────

    /** Satu-satunya rute yang boleh dibuka tanpa login. Tambah rute publik baru = ubah daftar ini dengan sadar. */
    private const RUTE_PUBLIK = [
        '/', 'errors/419-timeout', 'forgot-password', 'l/{id}', 'login', 'logout', 'register/guru',
    ];

    /** Modul yang seluruh halamannya khusus admin. */
    private const MODUL_ADMIN = [
        'barang', 'gudang', 'kategori', 'laporan', 'laporan-kerusakan', 'peminjaman',
        'pengadaan', 'ruangan', 'school-setting', 'users', 'activity-log',
    ];

    /** Pengecualian yang SENGAJA terbuka untuk semua pengguna yang sudah login. */
    private const BOLEH_SEMUA_LOGIN = [
        'barang.index', 'barang.show', 'ruangan.index', 'ruangan.show',
        'ruangan.export.dbr', // export DBR/DBL satu ruangan (sudah begitu sejak awal)
    ];

    private function semuaRute(): array
    {
        return collect(Route::getRoutes()->getRoutes())->filter(fn ($r) => ! str_starts_with($r->uri(), '_') && $r->uri() !== 'up' && ! str_starts_with($r->uri(), 'storage/'))->all();
    }

    public function test_hanya_rute_yang_diizinkan_yang_publik(): void
    {
        $publik = [];
        foreach ($this->semuaRute() as $r) {
            if (! in_array('auth', $r->gatherMiddleware(), true)) {
                $publik[] = $r->uri();
            }
        }

        $tidakDiizinkan = array_values(array_diff(array_unique($publik), self::RUTE_PUBLIK));
        $this->assertSame([], $tidakDiizinkan, 'Rute ini terbuka tanpa login: ' . implode(', ', $tidakDiizinkan));
    }

    public function test_semua_rute_memakai_grup_web_dan_akun_siap(): void
    {
        $bermasalah = [];
        foreach ($this->semuaRute() as $r) {
            $mw = $r->gatherMiddleware();
            if (! in_array('web', $mw, true)) {
                $bermasalah[] = $r->uri() . ' (tanpa grup web/CSRF)';
            }
            if (in_array('auth', $mw, true) && ! in_array('account.ready', $mw, true)) {
                $bermasalah[] = $r->uri() . ' (auth tanpa account.ready)';
            }
        }

        $this->assertSame([], $bermasalah, implode("\n", $bermasalah));
    }

    public function test_modul_admin_semua_rutenya_dikunci_role_admin(): void
    {
        $bocor = [];
        foreach ($this->semuaRute() as $r) {
            $segmen = explode('/', $r->uri())[0];
            if (! in_array($segmen, self::MODUL_ADMIN, true)) {
                continue;
            }
            if (in_array($r->getName(), self::BOLEH_SEMUA_LOGIN, true)) {
                continue;
            }
            // ada role:admin, atau role:admin,pemohon (cetak PDF milik sendiri)
            $dikunci = collect($r->gatherMiddleware())->contains(fn ($m) => is_string($m) && str_starts_with($m, 'role:'));
            if (! $dikunci) {
                $bocor[] = implode('|', $r->methods()) . ' ' . $r->uri();
            }
        }

        $this->assertSame([], $bocor, 'Rute modul admin tanpa role: ' . implode(', ', $bocor));
    }

    public function test_modul_pemohon_dikunci_role_pemohon(): void
    {
        $bocor = [];
        foreach ($this->semuaRute() as $r) {
            $segmen = explode('/', $r->uri())[0];
            if (! in_array($segmen, ['peminjaman-barang', 'pengajuan-laporan'], true)) {
                continue;
            }
            if (! in_array('role:pemohon', $r->gatherMiddleware(), true)) {
                $bocor[] = implode('|', $r->methods()) . ' ' . $r->uri();
            }
        }

        $this->assertSame([], $bocor, 'Rute pemohon tanpa role:pemohon: ' . implode(', ', $bocor));
    }

    // ── 2. Peran non-admin ditolak di aksi tulis ─────────────────────────

    public static function aksiTulisAdmin(): array
    {
        return [
            'Tambah barang'            => ['post',   'barang.store',                  null],
            'Ubah barang'              => ['put',    'barang.update',                 'barang'],
            'Hapus barang'             => ['delete', 'barang.destroy',                'barang'],
            'Tambah gudang'            => ['post',   'gudang.store',                  null],
            'Hapus gudang'             => ['delete', 'gudang.destroy',                'gudang'],
            'Tambah kategori'          => ['post',   'kategori.store',                null],
            'Hapus kategori'           => ['delete', 'kategori.destroy',              'kategori'],
            'Tambah ruangan'           => ['post',   'ruangan.store',                 null],
            'Ubah ruangan'             => ['put',    'ruangan.update',                'ruangan'],
            'Hapus ruangan'            => ['delete', 'ruangan.destroy',               'ruangan'],
            'Ajukan pengadaan'         => ['post',   'pengadaan.store',               null],
            'Ubah status pengadaan'    => ['patch',  'pengadaan.status',              'pengadaan'],
            'Hapus pengadaan'          => ['delete', 'pengadaan.destroy',             'pengadaan'],
            'Form pindah barang'       => ['get',    'pengadaan.pindah',              'pengadaan'],
            'Pindahkan barang'         => ['post',   'pengadaan.pindah.store',        'pengadaan'],
            'Setujui peminjaman'       => ['patch',  'peminjaman.updateStatus',       'peminjaman'],
            'Hapus peminjaman'         => ['delete', 'peminjaman.destroy',            'peminjaman'],
            'Konfirmasi laporan rusak' => ['patch',  'laporan-kerusakan.konfirmasi',  'laporan'],
            'Rusak total'              => ['patch',  'laporan-kerusakan.rusak-total', 'laporan'],
            'Hapus laporan'            => ['delete', 'laporan-kerusakan.destroy',     'laporan'],
            'Tambah pengguna'          => ['post',   'users.store',                   null],
            'Ubah pengguna'            => ['put',    'users.update',                  'user'],
            'Hapus pengguna'           => ['delete', 'users.destroy',                 'user'],
            'Ubah pengaturan sekolah'  => ['put',    'school-setting.update',         null],
        ];
    }

    /** Satu set data nyata supaya id pada rute benar-benar ada (bukan 404 sebelum cek peran). */
    private function dataNyata(): array
    {
        $pemilik = $this->guru();
        $barang  = $this->barang(3);
        $p       = PeminjamanBarang::create([
            'kode_peminjaman' => 'PJM-S1', 'peminjam_id' => $pemilik->id, 'nama_kegiatan' => 'Pramuka',
            'tanggal_pinjam' => now(), 'tanggal_kembali' => now()->addDay(), 'status' => 'menunggu',
        ]);
        $laporan = LaporanKerusakan::create([
            'kode_laporan' => 'LPR-S1', 'barang_id' => $barang->id, 'pelapor_id' => $pemilik->id,
            'deskripsi_kerusakan' => 'Rusak', 'jumlah_rusak' => 1, 'status' => 'menunggu', 'tanggal_lapor' => now(),
        ]);

        return [
            'barang' => $barang->id, 'gudang' => $this->gudang()->id, 'kategori' => $this->kategori()->id,
            'ruangan' => $this->ruangan()->id, 'pengadaan' => $this->pengadaan($barang, $this->ruangan(), 1, 'diajukan')->id,
            'peminjaman' => $p->id, 'laporan' => $laporan->id, 'user' => $pemilik->id,
        ];
    }

    private function urlAksi(string $route, ?string $kunci, array $ids): string
    {
        return $kunci === null ? route($route) : route($route, $ids[$kunci]);
    }

    #[DataProvider('aksiTulisAdmin')]
    public function test_guru_ditolak_pada_aksi_tulis_admin(string $metode, string $route, ?string $kunci): void
    {
        $ids = $this->dataNyata();
        $url = $this->urlAksi($route, $kunci, $ids);

        $this->actingAs($this->guru())->{$metode}($url, [])->assertForbidden();
    }

    #[DataProvider('aksiTulisAdmin')]
    public function test_tamu_ditolak_pada_aksi_tulis_admin(string $metode, string $route, ?string $kunci): void
    {
        $ids = $this->dataNyata();
        $url = $this->urlAksi($route, $kunci, $ids);

        $this->{$metode}($url, [])->assertRedirect(route('login'));
    }

    public function test_data_tidak_berubah_setelah_guru_mencoba_menghapus(): void
    {
        $ids = $this->dataNyata();
        $this->actingAs($this->guru());

        $this->delete(route('barang.destroy', $ids['barang']));
        $this->delete(route('ruangan.destroy', $ids['ruangan']));
        $this->delete(route('users.destroy', $ids['user']));

        $this->assertDatabaseHas('barangs', ['id' => $ids['barang']]);
        $this->assertDatabaseHas('ruangans', ['id' => $ids['ruangan']]);
        $this->assertDatabaseHas('users', ['id' => $ids['user']]);
    }

    // ── Peran lain (selain petugas_sarpras & guru) ───────────────────────

    public static function peranAdmin(): array
    {
        return ['wakil_kepala' => ['wakil_kepala'], 'administrator' => ['administrator'], 'petugas_sarpras' => ['petugas_sarpras']];
    }

    public static function peranPemohon(): array
    {
        return ['guru' => ['guru'], 'wali' => ['wali'], 'staff' => ['staff']];
    }

    #[DataProvider('peranAdmin')]
    public function test_semua_peran_admin_bisa_membuka_menu_admin(string $peran): void
    {
        $this->actingAs($this->buatUser($peran));
        foreach (['dashboard', 'pengadaan.index', 'users.index', 'laporan.index', 'gudang.index', 'ruangan.create'] as $r) {
            $this->get(route($r))->assertOk();
        }
        $this->get(route('peminjaman-barang.index'))->assertForbidden();
    }

    #[DataProvider('peranPemohon')]
    public function test_semua_peran_pemohon_hanya_menu_pemohon(string $peran): void
    {
        $this->actingAs($this->buatUser($peran));
        foreach (['dashboard', 'peminjaman-barang.index', 'pengajuan-laporan.index', 'barang.index', 'ruangan.index'] as $r) {
            $this->get(route($r))->assertOk();
        }
        foreach (['users.index', 'pengadaan.index', 'gudang.index', 'laporan.index', 'ruangan.create'] as $r) {
            $this->get(route($r))->assertForbidden();
        }
    }

    // ── 3. Tidak bisa mengintip data milik orang lain (IDOR) ─────────────

    public function test_guru_tidak_bisa_membuka_atau_mengubah_data_guru_lain(): void
    {
        $pemilik = $this->guru();
        $lain    = $this->guru();
        $barang  = $this->barang(3);

        $p = PeminjamanBarang::create([
            'kode_peminjaman' => 'PJM-S2', 'peminjam_id' => $pemilik->id, 'nama_kegiatan' => 'Rahasia',
            'tanggal_pinjam' => now(), 'tanggal_kembali' => now()->addDay(), 'status' => 'menunggu',
        ]);
        $laporan = LaporanKerusakan::create([
            'kode_laporan' => 'LPR-S2', 'barang_id' => $barang->id, 'pelapor_id' => $pemilik->id,
            'deskripsi_kerusakan' => 'Rahasia', 'jumlah_rusak' => 1, 'status' => 'menunggu', 'tanggal_lapor' => now(),
        ]);

        $this->actingAs($lain);
        $dilarang = [
            $this->get(route('peminjaman-barang.show', $p->id)),
            $this->delete(route('peminjaman-barang.destroy', $p->id)),
            $this->get(route('pengajuan-laporan.show', $laporan->id)),
            $this->get(route('pengajuan-laporan.edit', $laporan->id)),
            $this->put(route('pengajuan-laporan.update', $laporan->id), ['deskripsi_kerusakan' => 'diubah']),
            $this->delete(route('pengajuan-laporan.destroy', $laporan->id)),
        ];
        foreach ($dilarang as $i => $res) {
            $this->assertContains($res->getStatusCode(), [403, 404], "Aksi #{$i} milik orang lain seharusnya ditolak, malah {$res->getStatusCode()}");
        }

        $this->assertDatabaseHas('peminjaman_barangs', ['id' => $p->id]);
        $this->assertDatabaseHas('laporan_kerusakans', ['id' => $laporan->id, 'deskripsi_kerusakan' => 'Rahasia']);

        // pemilik sendiri tetap bisa (ganti pengguna = buang sesi lama, seperti login di browser lain)
        $this->flushSession();
        $this->actingAs($pemilik);
        $this->get(route('peminjaman-barang.show', $p->id))->assertOk();
        $this->get(route('pengajuan-laporan.show', $laporan->id))->assertOk();
    }

    // ── 4. Tidak bisa menaikkan peran sendiri ────────────────────────────

    public function test_guru_tidak_bisa_menaikkan_peran_lewat_profil(): void
    {
        $guru = $this->guru();

        $this->actingAs($guru)->put(route('profile.update'), [
            'name' => 'Budi Santoso', 'email' => $guru->email, 'nip' => $guru->nip, 'no_hp' => $guru->no_hp,
            'role' => 'administrator',
        ]);

        $this->assertSame('guru', $guru->fresh()->role);
        $this->actingAs($guru->fresh())->get(route('users.index'))->assertForbidden();
    }

    // ── 5. Teks pengguna tampil aman (XSS) ───────────────────────────────

    public function test_nama_ruangan_dan_barang_di_halaman_di_escape(): void
    {
        $xss = '<script>alert("xss")</script>';
        $ruangan = $this->ruangan('area_luar', 'OUT-XSS', $xss);
        $barang  = $this->barang(1);
        $barang->update(['nama_barang' => $xss]);

        $this->actingAs($this->admin());
        foreach ([route('ruangan.index'), route('ruangan.show', $ruangan->id), route('barang.index'), route('barang.show', $barang->id)] as $url) {
            $this->get($url)->assertOk()->assertDontSee($xss, false);
        }
    }
}
