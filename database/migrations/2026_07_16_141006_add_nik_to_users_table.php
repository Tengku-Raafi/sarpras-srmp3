<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('nip');
        });

        // NIP sekarang opsional (dulu wajib) karena tidak semua staff punya NIP.
        // Verifikasi identitas sekarang bisa pakai NIP ATAU NIK (lihat kolom di atas).
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nik');
            $table->string('nip', 50)->nullable(false)->change();
        });
    }
};