<?php

use App\Support\Phone;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - Menghapus kolom NIK (data KTP tidak perlu disimpan; identitas pegawai cukup NIP)
 * - Menyeragamkan no_hp ke format 628xxxx
 *
 * PENTING: backup database dulu. Data NIK yang dihapus tidak bisa dikembalikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Seragamkan format nomor yang sudah ada (08xx / +62xx -> 628xx)
        DB::table('users')->whereNotNull('no_hp')->orderBy('id')->each(function ($u) {
            $norm = Phone::normalize($u->no_hp);
            if ($norm && $norm !== $u->no_hp) {
                DB::table('users')->where('id', $u->id)->update(['no_hp' => $norm]);
            }
        });

        if (Schema::hasColumn('users', 'nik')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('nik');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nik')) {
                $table->string('nik', 20)->nullable()->after('nip');
            }
        });
    }
};
