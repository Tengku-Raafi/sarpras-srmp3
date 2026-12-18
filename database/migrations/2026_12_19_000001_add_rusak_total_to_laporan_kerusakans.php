<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_kerusakans', fn (Blueprint $t) => $t->boolean('rusak_total')->default(false));
    }

    public function down(): void
    {
        Schema::table('laporan_kerusakans', fn (Blueprint $t) => $t->dropColumn('rusak_total'));
    }
};
