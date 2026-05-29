<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('distribusi_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_distribusi')->unique();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->date('tanggal_distribusi');
            $table->text('keterangan')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwal_pemeliharaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemeliharaan');
            $table->foreignId('barang_id')->nullable()->constrained('barangs')->nullOnDelete();
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangans')->nullOnDelete();
            $table->enum('jenis', ['rutin', 'insidental'])->default('rutin');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->enum('status', ['aktif', 'selesai', 'batal'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('pengadaan_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengadaan')->unique();
            $table->string('nama_barang');
            $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
            $table->integer('jumlah');
            $table->string('sumber_dana')->nullable();
            $table->date('tanggal_pengadaan');
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->enum('status', ['diajukan', 'disetujui', 'selesai', 'ditolak'])->default('diajukan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pengadaan_barangs');
        Schema::dropIfExists('jadwal_pemeliharaans');
        Schema::dropIfExists('distribusi_barangs');
    }
};
