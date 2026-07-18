<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        if (Schema::hasColumn('barangs', 'merek')) {
            $table->dropColumn('merek');
        }
        if (Schema::hasColumn('barangs', 'nomor_seri')) {
            $table->dropColumn('nomor_seri');
        }
    });
}

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('merek', 100)->nullable();
            $table->string('nomor_seri', 100)->nullable();
        });
    }
};