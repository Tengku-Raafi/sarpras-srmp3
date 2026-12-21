<?php

namespace Tests\Feature;

use App\Models\Ruangan;
use App\Support\RuanganDbrExcelBuilder;
use Tests\TestCase;

class BangunanDanPinjamTest extends TestCase
{
    public function test_kop_dbr_memuat_bangunan_dan_ruangan(): void
    {
        $ruangan = new Ruangan(['kode_ruangan' => 'P1-K1', 'nama_ruangan' => 'Kamar 1', 'bangunan' => 'Asrama Puri 1', 'jenis' => 'asrama']);
        $sheet = RuanganDbrExcelBuilder::build($ruangan, collect())->getActiveSheet();

        $this->assertSame(': Asrama Puri 1', $sheet->getCell('H9')->getValue());
        $this->assertSame(': Kamar 1', $sheet->getCell('H10')->getValue());
    }
}
