<?php
// 2024_01_01_000000_modify_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['petugas_sarpras', 'guru', 'wakil_kepala'])->default('guru')->after('email');
            $table->string('foto')->nullable()->after('role');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'foto']);
        });
    }
};
