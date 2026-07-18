<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Nullable karena laporan lama belum punya data ini, dan laporan yang
    // dibuat lewat form petugas (bukan guru) mungkin belum tentu diisi.
    public function up(): void
    {
        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            $table->foreignId('ruangan_id')->nullable()->after('barang_id')
                ->constrained('ruangans')->nullOnDelete();

            $table->foreignId('barang_label_id')->nullable()->after('ruangan_id')
                ->constrained('barang_labels')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ruangan_id');
            $table->dropConstrainedForeignId('barang_label_id');
        });
    }
};