<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjaman_barangs', function (Blueprint $table) {
        $table->unsignedBigInteger('dikonfirmasi_oleh')->nullable()->after('catatan');
        $table->timestamp('dikonfirmasi_at')->nullable()->after('dikonfirmasi_oleh');
        $table->foreign('dikonfirmasi_oleh')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_barangs', function (Blueprint $table) {
        $table->dropForeign(['dikonfirmasi_oleh']);
        $table->dropColumn(['dikonfirmasi_oleh', 'dikonfirmasi_at']);
        });
    }
};
