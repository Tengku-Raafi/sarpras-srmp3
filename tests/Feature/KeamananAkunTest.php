<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BarangLabel;
use App\Models\Kategori;
use App\Models\PeminjamanBarang;
use App\Models\User;
use App\Support\Phone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class KeamananAkunTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $o = []): User
    {
        static $n = 0;
        $n++;

        return User::create($o + [
            'name' => 'Budi Santoso', 'email' => "user{$n}@srmp3.sch.id", 'password' => 'Lama1234',
            'role' => 'guru', 'nip' => '1980010120050' . str_pad($n, 5, '0', STR_PAD_LEFT),
            'no_hp' => '62812' . str_pad($n, 8, '0', STR_PAD_LEFT),
        ]);
    }

    private function admin(): User
    {
        return $this->user(['role' => 'petugas_sarpras']);
    }

    /** Ganti pengguna dalam satu tes: sesi lama dibuang, seperti login di browser lain. */
    private function sebagai(User $u): static
    {
        $this->flushSession();

        return $this->actingAs($u);
    }

    private function barang(int $jumlah = 5): Barang
    {
        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);
        $barang = Barang::create([
            'kode_barang' => 'BRG-1', 'nama_barang' => 'Proyektor', 'kategori_id' => $kategori->id,
            'kondisi' => 'baik', 'jumlah' => $jumlah, 'tanggal_masuk' => '2026-01-01',
        ]);
        $barang->labels()->create(['urutan' => 1, 'kode_label' => 'L-1', 'kondisi' => 'baik']);

        return $barang;
    }

    private function pinjam(User $u, Barang $b, int ...$jumlah): PeminjamanBarang
    {
        $p = PeminjamanBarang::create([
            'kode_peminjaman' => 'PJM-1', 'peminjam_id' => $u->id, 'nama_kegiatan' => 'Pramuka',
            'tanggal_pinjam' => now(), 'tanggal_kembali' => now()->addDay(), 'status' => 'menunggu',
        ]);
        foreach ($jumlah as $j) {
            $p->items()->create(['barang_id' => $b->id, 'jumlah' => $j]);
        }

        return $p;
    }

    private function dataDaftar(array $o = []): array
    {
        return $o + [
            'name' => 'Siti Aminah', 'email' => 'siti@srmp3.sch.id', 'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123', 'nip' => '199001012015012001',
            'no_hp' => '081298765432', 'jenis_kelamin' => 'perempuan',
        ];
    }

    public function test_reset_password_tanpa_bukti_sudah_dihapus(): void
    {
        $u = $this->user();

        foreach (['/password/check-email', '/password/reset-direct'] as $url) {
            $this->post($url, ['email' => $u->email, 'identitas' => $u->nip,
                'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'])->assertNotFound();
        }

        $this->assertTrue(Hash::check('Lama1234', $u->fresh()->password));
        $this->get('/forgot-password')->assertOk()->assertSee('dikirim ke petugas sarpras');
    }

    public function test_login_dikunci_setelah_5_kali_salah(): void
    {
        $u = $this->user();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $u->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $u->email, 'password' => 'Lama1234'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registrasi_menyimpan_hp_62_dan_selalu_role_guru(): void
    {
        $this->get('/register/guru')->assertOk()->assertDontSee('name="nik"', false);
        $this->post('/register/guru', $this->dataDaftar(['role' => 'administrator']))->assertRedirect('/dashboard');

        $u = User::where('email', 'siti@srmp3.sch.id')->firstOrFail();
        $this->assertSame('6281298765432', $u->no_hp);
        $this->assertSame('guru', $u->role);
        $this->assertFalse(Schema::hasColumn('users', 'nik'));
    }

    public function test_registrasi_menolak_data_tidak_lengkap_dan_password_lemah(): void
    {
        $this->post('/register/guru', $this->dataDaftar(['nip' => '']))->assertSessionHasErrors('nip');
        $this->post('/register/guru', $this->dataDaftar(['no_hp' => '']))->assertSessionHasErrors('no_hp');
        $this->post('/register/guru', $this->dataDaftar(['email' => 'siti@gmail.com']))->assertSessionHasErrors('email');
        $this->post('/register/guru', $this->dataDaftar(['password' => 'hanyahuruf', 'password_confirmation' => 'hanyahuruf']))
            ->assertSessionHasErrors('password');
        $this->assertSame('6281234567890', Phone::normalize('+62 812-3456-7890'));
    }

    public function test_akun_lama_tanpa_hp_diarahkan_ke_profil(): void
    {
        $u = $this->user(['no_hp' => null]);
        $this->actingAs($u)->get('/dashboard')->assertRedirect('/profile');
        $this->actingAs($u)->get('/profile')->assertOk();
    }

    public function test_ganti_password_wajib_password_lama_dan_sesi_ini_tetap_login(): void
    {
        $u = $this->user();
        $this->post('/login', ['email' => $u->email, 'password' => 'Lama1234']);

        $data = ['name' => $u->name, 'email' => $u->email, 'nip' => $u->nip, 'no_hp' => $u->no_hp,
            'password' => 'Baru12345', 'password_confirmation' => 'Baru12345'];

        $this->put('/profile', $data)->assertSessionHasErrors('current_password');
        $this->put('/profile', $data + ['current_password' => 'Lama1234'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('Baru12345', $u->fresh()->password));
        $this->get('/dashboard')->assertOk();
    }

    public function test_sesi_lama_keluar_setelah_password_diubah_di_tempat_lain(): void
    {
        $u = $this->user();
        $this->post('/login', ['email' => $u->email, 'password' => 'Lama1234']);
        $this->get('/dashboard')->assertOk();

        User::find($u->id)->update(['password' => 'Direset123']);
        $this->app['auth']->forgetGuards();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_halaman_kelola_pengguna_tetap_tampil(): void
    {
        $admin = $this->admin();
        $guru = $this->user();

        foreach (['/users', '/users/create', "/users/{$guru->id}/edit"] as $url) {
            $this->sebagai($admin)->get($url)->assertOk();
        }
    }

    public function test_guru_tidak_bisa_melihat_laporan_orang_lain_atau_cetak_label(): void
    {
        $guru = $this->user();
        $barang = $this->barang();

        $this->actingAs($guru)->get('/laporan-kerusakan')->assertForbidden();
        $this->actingAs($guru)->get("/barang/{$barang->id}/cetak-label")->assertForbidden();
        $this->actingAs($guru)->get("/barang/{$barang->id}")->assertOk()->assertDontSee('cetak-label');
        $this->sebagai($this->admin())->get('/laporan-kerusakan')->assertOk();
        $this->sebagai($this->admin())->get("/barang/{$barang->id}")->assertOk()->assertSee('cetak-label');
    }

    public function test_baris_barang_dobel_tidak_bisa_melewati_stok(): void
    {
        $guru = $this->user();
        $barang = $this->barang(5);

        $this->actingAs($guru)->post('/peminjaman-barang', [
            'nama_kegiatan' => 'Pramuka',
            'tanggal_pinjam' => now()->toDateString(), 'tanggal_kembali' => now()->addDay()->toDateString(),
            'barang_ids' => [$barang->id, $barang->id], 'jumlah' => [4, 4],
        ])->assertSessionHasErrors('barang_ids');

        $p = $this->pinjam($guru, $barang, 4, 4);
        $this->sebagai($this->admin())->patch("/peminjaman/{$p->id}/status", ['status' => 'disetujui'])
            ->assertSessionHas('error');
        $this->assertSame(5, (int) $barang->fresh()->jumlah);
        $this->assertSame('menunggu', $p->fresh()->status);
    }

    public function test_setujui_dan_selesai_menghitung_stok_dengan_benar(): void
    {
        $barang = $this->barang(5);
        $p = $this->pinjam($this->user(), $barang, 2);
        $admin = $this->admin();

        $this->sebagai($admin)->patch("/peminjaman/{$p->id}/status", ['status' => 'disetujui']);
        $this->sebagai($admin)->patch("/peminjaman/{$p->id}/status", ['status' => 'disetujui']);
        $this->assertSame(3, (int) $barang->fresh()->jumlah);

        $this->sebagai($admin)->patch("/peminjaman/{$p->id}/status", ['status' => 'selesai']);
        $this->assertSame(5, (int) $barang->fresh()->jumlah);
    }

    public function test_teks_pengguna_tidak_jadi_rumus_excel(): void
    {
        $sheet = (new Spreadsheet())->getActiveSheet();
        $sheet->setCellValue('A1', '=HYPERLINK("http://contoh.invalid","klik")');
        $sheet->setCellValue('A2', 12);

        $this->assertSame('s', $sheet->getCell('A1')->getDataType());
        $this->assertSame('n', $sheet->getCell('A2')->getDataType());
    }

    public function test_header_keamanan_ada(): void
    {
        $this->get('/login')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
