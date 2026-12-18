<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ikon tiap mitra, dipakai di sidebar. Mitra yang sudah ada diberi ikon
    // sesuai tampilan sebelumnya supaya sidebar tidak berubah.
    public function up(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->string('ikon', 50)->nullable()->after('deskripsi');
        });

        $peta = [
            'biro umum' => 'bi-bank2',
            'pusdiklat' => 'bi-mortarboard-fill',
            'pu'        => 'bi-cone-striped',
            'kemen pu'  => 'bi-cone-striped',
            'kemensos'  => 'bi-people-fill',
        ];
        foreach (DB::table('kategoris')->get() as $k) {
            $ikon = $peta[strtolower(trim($k->nama_kategori))] ?? 'bi-building-check';
            DB::table('kategoris')->where('id', $k->id)->update(['ikon' => $ikon]);
        }
    }

    public function down(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropColumn('ikon');
        });
    }
};
