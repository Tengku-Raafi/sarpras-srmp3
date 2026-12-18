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
            $table->enum('kondisi', ['baik', 'perlu_perbaikan', 'rusak'])
                ->default('baik')
                ->after('kode_label');
        });

        // Unit yang udah ada sebelumnya ikut kondisi barang induknya masing-masing,
        // biar nggak semua ke-reset jadi "baik" begitu saja.
        DB::statement('
            UPDATE barang_labels
            SET kondisi = (SELECT barangs.kondisi FROM barangs WHERE barangs.id = barang_labels.barang_id)
        ');
    }

    public function down(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->dropColumn('kondisi');
        });
    }
};