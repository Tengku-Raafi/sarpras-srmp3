<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('school_settings', function (Blueprint $table) {
        $table->id();
        $table->string('nama_sekolah');
        $table->string('singkatan')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('logo')->nullable(); // path ke file logo
        $table->string('alamat')->nullable();
        $table->string('email')->nullable();
        $table->string('telepon')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
