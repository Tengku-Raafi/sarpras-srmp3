<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mempercepat query "pesan/reaksi belum dibaca" yang dijalankan setiap polling chat.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->index(['read_at', 'user_id'], 'chat_messages_read_user_idx');
        });
        Schema::table('chat_reactions', function (Blueprint $t) {
            $t->index(['read_at', 'user_id'], 'chat_reactions_read_user_idx');
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->dropIndex('chat_messages_read_user_idx');
        });
        Schema::table('chat_reactions', function (Blueprint $t) {
            $t->dropIndex('chat_reactions_read_user_idx');
        });
    }
};
