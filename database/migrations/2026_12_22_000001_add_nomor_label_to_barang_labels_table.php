<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->unsignedInteger('nomor_label')->nullable()->after('urutan');
        });

        // Data lama: ambil angka paling belakang dari kode label, kalau tidak ada pakai urutan
        DB::table('barang_labels')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $nomor = preg_match('/\/(\d{1,9})\s*$/', $row->kode_label, $m) ? (int) $m[1] : $row->urutan;
                DB::table('barang_labels')->where('id', $row->id)->update(['nomor_label' => $nomor]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->dropColumn('nomor_label');
        });
    }
};
