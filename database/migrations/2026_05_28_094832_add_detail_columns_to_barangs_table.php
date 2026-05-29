<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('merek')->nullable()->after('harga_satuan');
            $table->string('nomor_seri')->nullable()->after('merek');
        });
    }
    
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['merek', 'nomor_seri']);
        });
    }
};
