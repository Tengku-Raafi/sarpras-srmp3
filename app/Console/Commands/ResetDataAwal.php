<?php

namespace App\Console\Commands;

use App\Models\{Barang, BarangLabel, ChatMessage, ChatReaction, LaporanKerusakan, PeminjamanBarang, PeminjamanItem, User};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB, Storage};

class ResetDataAwal extends Command
{
    protected $signature = 'sarpras:reset-data';
    protected $description = 'Hapus laporan kerusakan, peminjaman, chat, dan akun non-admin; ID mulai dari 1 lagi';

    public function handle(): int
    {
        $this->table(['Data', 'Akan dihapus'], [
            ['Laporan kerusakan', LaporanKerusakan::count()],
            ['Peminjaman', PeminjamanBarang::count()],
            ['Akun guru/wali/staff', User::whereNotIn('role', User::ADMIN_ROLES)->count()],
        ]);
        $this->info('Akun yang dipertahankan: ' . User::whereIn('role', User::ADMIN_ROLES)->pluck('email')->implode(', '));

        if (!$this->confirm('Data tidak bisa dikembalikan. Sudah backup database dan mau lanjut?')) {
            return self::FAILURE;
        }

        DB::transaction(function () {
            // Kembalikan stok yang masih dipinjam
            foreach (PeminjamanBarang::with('items')->where('status', 'disetujui')->get() as $p) {
                foreach ($p->items as $item) {
                    Barang::whereKey($item->barang_id)->increment('jumlah', $item->jumlah);
                }
            }

            // Kondisi unit yang pernah dilaporkan kembali baik (rusak total tetap rusak)
            $labels = BarangLabel::whereIn('id', LaporanKerusakan::where('rusak_total', false)->pluck('barang_label_id')->filter())->get();
            foreach ($labels as $label) {
                $label->update(['kondisi' => 'baik']);
                $label->barang?->recalcKondisiFromLabels();
            }

            PeminjamanItem::query()->delete();
            PeminjamanBarang::query()->delete();
            LaporanKerusakan::query()->delete();
            ChatReaction::query()->delete();
            ChatMessage::query()->delete();

            $hapus = User::whereNotIn('role', User::ADMIN_ROLES)->pluck('id');
            DB::table('sessions')->whereIn('user_id', $hapus)->delete();
            User::whereIn('id', $hapus)->delete();
        });

        // Di luar transaksi: ALTER TABLE di MySQL memaksa commit
        foreach ([new LaporanKerusakan, new PeminjamanBarang, new PeminjamanItem, new ChatMessage, new ChatReaction] as $model) {
            $t = $model->getTable();
            match (DB::getDriverName()) {
                'mysql', 'mariadb' => DB::statement("ALTER TABLE {$t} AUTO_INCREMENT = 1"),
                'sqlite'           => DB::table('sqlite_sequence')->where('name', $t)->delete(),
                'pgsql'            => DB::statement("ALTER SEQUENCE {$t}_id_seq RESTART WITH 1"),
                default            => null,
            };
        }

        Storage::disk('public')->deleteDirectory('laporan');
        $this->info('Selesai. Guru bisa daftar ulang.');

        return self::SUCCESS;
    }
}
