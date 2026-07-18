<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('urutan');
            $table->string('kode_label', 191);
            $table->timestamps();

            $table->unique(['barang_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_labels');
    }
};