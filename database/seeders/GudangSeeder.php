<?php

namespace Database\Seeders;

use App\Models\Gudang;
use Illuminate\Database\Seeder;

class GudangSeeder extends Seeder
{
    public function run(): void
    {
        $gudangs = [
            'Gudang Sarpras',
            'Gudang TU',
            'Gudang Sebelah Kelas 8A',
        ];

        foreach ($gudangs as $nama) {
            Gudang::firstOrCreate(['nama_gudang' => $nama]);
        }
    }
}