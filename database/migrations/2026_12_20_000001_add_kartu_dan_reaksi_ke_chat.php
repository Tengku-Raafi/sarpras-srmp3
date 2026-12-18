<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pesan kartu (mis. peminjaman): type + id data yang dirujuk
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->string('type', 20)->nullable()->after('body');
            $t->unsignedBigInteger('ref_id')->nullable()->after('type');
            $t->index(['type', 'ref_id']);
        });

        // Reaksi emoji: satu reaksi per pengguna per pesan (seperti WhatsApp)
        Schema::create('chat_reactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('chat_message_id')->constrained('chat_messages')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('emoji', 16);
            $t->timestamps();
            $t->unique(['chat_message_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_reactions');
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->dropIndex(['type', 'ref_id']);
            $t->dropColumn(['type', 'ref_id']);
        });
    }
};
