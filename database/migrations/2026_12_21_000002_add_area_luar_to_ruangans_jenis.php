<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Jenis ruangan ketiga: "area_luar" untuk lokasi di luar bangunan
    // (halaman, area tandon & pompa, area jemuran, dll.) supaya barang outdoor
    // tetap punya tujuan distribusi yang jelas lewat menu Pengadaan.
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ruangans MODIFY jenis ENUM('sekolah','asrama','area_luar') NOT NULL DEFAULT 'sekolah'");
            return;
        }

        // SQLite (tes/dev): enum disimpan sebagai varchar + CHECK yang menolak nilai baru,
        // jadi kolom dibuat ulang sebagai string biasa. Nilai tetap dijaga validasi di controller.
        Schema::table('ruangans', function (Blueprint $table) {
            $table->string('jenis', 20)->default('sekolah')->change();
        });
    }

    public function down(): void
    {
        // Ruangan area_luar dikembalikan ke 'sekolah' dulu supaya enum lama valid.
        DB::table('ruangans')->where('jenis', 'area_luar')->update(['jenis' => 'sekolah']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE ruangans MODIFY jenis ENUM('sekolah','asrama') NOT NULL DEFAULT 'sekolah'");
        }
    }
};
