<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // gudang_id menyimpan gudang fisik unit ini disimpan SELAMA belum
    // didistribusikan ke ruangan (ruangan_id masih null). Begitu unit
    // didistribusikan (ruangan_id terisi lewat pengadaan), gudang_id
    // tetap tersimpan sebagai riwayat asal gudangnya.
    public function up(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->foreignId('gudang_id')->nullable()->after('barang_id')
                ->constrained('gudangs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gudang_id');
        });
    }
};