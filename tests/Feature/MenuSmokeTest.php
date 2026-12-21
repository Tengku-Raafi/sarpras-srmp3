<?php

namespace Tests\Feature;

use App\Models\BarangLabel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Concerns\MembuatDataUji;
use Tests\TestCase;

/**
 * Cek semua menu: tiap menu dibuka sebagai peran yang berhak (harus 200),
 * dicoba oleh peran yang tidak berhak (harus 403), dan oleh tamu (harus ke halaman login).
 * Nama dataset = nama menu, jadi hasil `php artisan test` langsung menunjukkan menu mana yang bermasalah.
 */
class MenuSmokeTest extends TestCase
{
    use MembuatDataUji, RefreshDatabase;

    // ── Daftar menu (nama route) ─────────────────────────────────────────

    public static function menuAdmin(): array
    {
        return [
            'Dashboard'            => ['dashboard'],
            'Data Barang'          => ['barang.index'],
            'Tambah Barang'        => ['barang.create'],
            'Gudang'               => ['gudang.index'],
            'Tambah Gudang'        => ['gudang.create'],
            'Kategori'             => ['kategori.index'],
            'Tambah Kategori'      => ['kategori.create'],
            'Data Ruangan'         => ['ruangan.index'],
            'Tambah Ruangan'       => ['ruangan.create'],
            'Pengadaan'            => ['pengadaan.index'],
            'Ajukan Pengadaan'     => ['pengadaan.create'],
            'Peminjaman (admin)'   => ['peminjaman.index'],
            'Laporan Kerusakan'    => ['laporan-kerusakan.index'],
            'Laporan'              => ['laporan.index'],
            'Kelola Pengguna'      => ['users.index'],
            'Tambah Pengguna'      => ['users.create'],
            'Cetak QR Pengguna'    => ['users.qr-print'],
            'Pengaturan Sekolah'   => ['school-setting.edit'],
            'Log Aktivitas'        => ['activity-log.index'],
            'Chat'                 => ['chat.index'],
            'Profil'               => ['profile.edit'],
        ];
    }

    public static function menuGuru(): array
    {
        return [
            'Dashboard'            => ['dashboard'],
            'Data Barang'          => ['barang.index'],
            'Data Ruangan'         => ['ruangan.index'],
            'Peminjaman Saya'      => ['peminjaman-barang.index'],
            'Ajukan Peminjaman'    => ['peminjaman-barang.create'],
            'Pengajuan Laporan'    => ['pengajuan-laporan.index'],
            'Buat Laporan Rusak'   => ['pengajuan-laporan.create'],
            'Chat'                 => ['chat.index'],
            'Profil'               => ['profile.edit'],
        ];
    }

    public static function menuKhususAdmin(): array
    {
        return [
            'Tambah Barang'        => ['barang.create'],
            'Gudang'               => ['gudang.index'],
            'Kategori'             => ['kategori.index'],
            'Tambah Ruangan'       => ['ruangan.create'],
            'Pengadaan'            => ['pengadaan.index'],
            'Peminjaman (admin)'   => ['peminjaman.index'],
            'Laporan Kerusakan'    => ['laporan-kerusakan.index'],
            'Laporan'              => ['laporan.index'],
            'Kelola Pengguna'      => ['users.index'],
            'Pengaturan Sekolah'   => ['school-setting.edit'],
            'Log Aktivitas'        => ['activity-log.index'],
            'Export DBR/DBL semua' => ['ruangan.export.dbr.all'],
            'Export Excel Ruangan' => ['ruangan.export.excel'],
            'Export PDF Ruangan'   => ['ruangan.export.pdf'],
        ];
    }

    public static function menuKhususPemohon(): array
    {
        return [
            'Peminjaman Saya'      => ['peminjaman-barang.index'],
            'Pengajuan Laporan'    => ['pengajuan-laporan.index'],
        ];
    }

    // ── Tes akses menu ───────────────────────────────────────────────────

    #[DataProvider('menuAdmin')]
    public function test_admin_bisa_membuka_menu(string $route): void
    {
        $this->actingAs($this->admin())->get(route($route))->assertOk();
    }

    #[DataProvider('menuGuru')]
    public function test_guru_bisa_membuka_menu(string $route): void
    {
        $this->actingAs($this->guru())->get(route($route))->assertOk();
    }

    #[DataProvider('menuKhususAdmin')]
    public function test_guru_tidak_boleh_membuka_menu_admin(string $route): void
    {
        $this->actingAs($this->guru())->get(route($route))->assertForbidden();
    }

    #[DataProvider('menuKhususPemohon')]
    public function test_admin_tidak_masuk_menu_khusus_pemohon(string $route): void
    {
        $this->actingAs($this->admin())->get(route($route))->assertForbidden();
    }

    #[DataProvider('menuAdmin')]
    public function test_tamu_diarahkan_ke_login(string $route): void
    {
        $this->get(route($route))->assertRedirect(route('login'));
    }

    public function test_halaman_publik_login_daftar_dan_lupa_password(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register.guru'))->assertOk();
        $this->get(route('password.request'))->assertOk();
    }

    // ── Halaman detail / edit (butuh data) ───────────────────────────────

    public function test_halaman_detail_dan_edit_untuk_admin(): void
    {
        $admin   = $this->admin();
        $ruangan = $this->ruangan('sekolah');
        $luar    = $this->ruangan('area_luar');
        $gudang  = $this->gudang();
        $barang  = $this->barang(4, $gudang);
        $diajukan = $this->pengadaan($barang, $ruangan, 1, 'diajukan');
        $selesai  = $this->pengadaan($barang, $luar, 2, 'selesai');
        $kategori = $this->kategori();

        $halaman = [
            'ruangan.show'      => [$ruangan->id],
            'ruangan.edit'      => [$ruangan->id],
            'ruangan (area luar) show' => null,
            'barang.show'       => [$barang->id],
            'barang.edit'       => [$barang->id],
            'gudang.show'       => [$gudang->id],
            'gudang.edit'       => [$gudang->id],
            'kategori.edit'     => [$kategori->id],
            'pengadaan.show'    => [$selesai->id],
            'pengadaan.edit'    => [$diajukan->id],
            'pengadaan.pindah'  => [$selesai->id],
            'users.edit'        => [$admin->id],
        ];

        $this->actingAs($admin);
        foreach ($halaman as $nama => $param) {
            $url = $param === null ? route('ruangan.show', $luar->id) : route($nama, $param);
            $this->get($url)->assertOk();
        }
    }

    public function test_guru_bisa_melihat_detail_ruangan_dan_barang(): void
    {
        $ruangan = $this->ruangan('area_luar', 'OUT-HLM', 'Halaman');
        $barang  = $this->barang(2);

        $this->actingAs($this->guru());
        $this->get(route('ruangan.show', $ruangan->id))->assertOk()->assertSee('Halaman');
        $this->get(route('barang.show', $barang->id))->assertOk();
    }

    public function test_halaman_label_publik_terbuka_tanpa_login(): void
    {
        $label = BarangLabel::first() ?? $this->barang(1)->labels()->first();

        $this->get(route('label.show', $label->id))->assertOk();
    }

    public function test_cetak_label_barang_dan_pengadaan(): void
    {
        $barang = $this->barang(3);
        $p      = $this->pengadaan($barang, $this->ruangan('sekolah'), 2, 'selesai');

        $this->actingAs($this->admin());
        $this->get(route('barang.print-label', $barang->id))->assertOk();
        $this->get(route('pengadaan.print-label', $p->id))->assertOk();
    }
}
