<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_reactions', function (Blueprint $t) {
            $t->timestamp('read_at')->nullable()->after('emoji');
        });

        // Reaksi yang sudah ada sebelum fitur notifikasi dianggap sudah dibaca
        DB::table('chat_reactions')->update(['read_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('chat_reactions', function (Blueprint $t) {
            $t->dropColumn('read_at');
        });
    }
};
