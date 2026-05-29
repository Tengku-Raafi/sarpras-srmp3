<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pengadaan_barangs', function (Blueprint $table) {
        $table->unsignedBigInteger('barang_id')->nullable()->after('nama_barang');
        $table->foreign('barang_id')->references('id')->on('barangs')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('pengadaan_barangs', function (Blueprint $table) {
        $table->dropForeign(['barang_id']);
        $table->dropColumn('barang_id');
    });
}
};
