<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ruangan_id nullable karena unit yang belum didistribusikan
    // (masih di gudang) belum punya ruangan tujuan.
    public function up(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->foreignId('ruangan_id')->nullable()->after('barang_id')
                ->constrained('ruangans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ruangan_id');
        });
    }
};