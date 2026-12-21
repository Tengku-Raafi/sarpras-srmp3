<?php

namespace Tests\Feature;

use App\Models\BarangLabel;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NomorLabelTest extends TestCase
{
    use RefreshDatabase;

    private function simpan(Kategori $mitra, array $label, array $manual)
    {
        return $this->post(route('barang.store'), [
            'nama_barang' => 'Meja', 'kategori_id' => $mitra->id, 'jumlah' => count($label),
            'kondisi' => 'baik', 'tanggal_masuk' => '2026-12-21',
            'label' => $label, 'label_manual' => $manual,
        ]);
    }

    public function test_nomor_dilanjutkan_dan_label_kembar_ditolak(): void
    {
        $this->withoutMiddleware();
        $this->actingAs(User::forceCreate(['name' => 'Admin', 'email' => 'a@b.test', 'password' => 'x', 'role' => 'petugas_sarpras']));
        $mitra = Kategori::create(['nama_kategori' => 'Biro Umum']);

        $this->simpan($mitra, ['x', 'x'], ['0', '0'])->assertSessionHasNoErrors();
        $this->simpan($mitra, ['x', 'x'], ['0', '0'])->assertSessionHasNoErrors();

        $this->assertSame([1, 2, 3, 4], BarangLabel::orderBy('id')->pluck('nomor_label')->map(fn ($n) => (int) $n)->all());
        $this->assertSame('MEJA/BIROUMUM/SRMP 3 PKU/2026/03', BarangLabel::orderBy('id')->skip(2)->first()->kode_label);

        $this->simpan($mitra, ['meja/biroumum/srmp 3 pku/2026/01'], ['1'])->assertSessionHasErrors('label');
        $this->assertSame(4, BarangLabel::count());
    }
}
