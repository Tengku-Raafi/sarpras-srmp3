<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah 3 nilai role baru: administrator, wali, staff.
     *
     * Permission tetap dikelompokkan jadi 2 tingkat (lihat App\Models\User):
     * - Tingkat admin   : petugas_sarpras, wakil_kepala, administrator (permission identik)
     * - Tingkat pemohon : guru, wali, staff (permission identik)
     *
     * Nama role spesifik tetap disimpan untuk keperluan identifikasi/laporan (jabatan),
     * bukan untuk membedakan hak akses.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'petugas_sarpras', 'wakil_kepala', 'administrator',
                'guru', 'wali', 'staff',
            ])->default('guru')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['petugas_sarpras', 'guru', 'wakil_kepala'])->default('guru')->change();
        });
    }
};