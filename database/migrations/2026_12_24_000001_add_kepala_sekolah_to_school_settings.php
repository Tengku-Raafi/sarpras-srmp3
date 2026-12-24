<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->string('nama_kepsek', 150)->nullable();
            $table->string('nip_kepsek', 30)->nullable();
        });

        // Isi awal kepala sekolah saat ini; selanjutnya diubah lewat Pengaturan Sekolah
        DB::table('school_settings')->update([
            'nama_kepsek' => 'Jeni Pebrianto, S.Pd., M.Pd',
            'nip_kepsek'  => '198702012010011003',
        ]);
    }

    public function down(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->dropColumn(['nama_kepsek', 'nip_kepsek']);
        });
    }
};
