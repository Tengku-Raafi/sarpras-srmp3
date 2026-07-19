<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->foreignId('pengadaan_id')->nullable()->after('ruangan_id')
                ->constrained('pengadaan_barangs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barang_labels', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengadaan_id');
        });
    }
};