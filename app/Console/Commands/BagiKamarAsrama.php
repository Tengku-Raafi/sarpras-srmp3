<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\BarangLabel;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BagiKamarAsrama extends Command
{
    protected $signature = 'sarpras:bagi-kamar {--jalankan : Benar-benar memindahkan (tanpa ini hanya menampilkan rencana)}';
    protected $description = 'Bagi barang per-kamar di Ruang Tengah tiap asrama ke kamar-kamarnya secara merata';

    // Barang yang lazimnya ada di tiap kamar. Sisanya tetap di Ruang Tengah.
    private const PER_KAMAR = ['Bunk Bed', 'Lemari Siswa/i', 'Kipas Angin Dinding', 'Tempat Tidur Kayu', 'Lemari Asrama Guru'];
    private const PER_KAMAR_GURU = ['Meja Guru', 'Kursi Guru']; // hanya untuk Asrama Guru Putra/Putri

    public function handle(): int
    {
        $jalan = (bool) $this->option('jalankan');
        $rencana = [];

        $tengah = Ruangan::where('jenis', 'asrama')->where('nama_ruangan', 'Ruang Tengah')->whereNotNull('bangunan')->orderBy('bangunan')->get();
        if ($tengah->isEmpty()) {
            $this->error('Tidak ada "Ruang Tengah" berbangunan. Jalankan dulu: php artisan sarpras:pecah-asrama');
            return self::FAILURE;
        }

        foreach ($tengah as $rt) {
            $kamar = Ruangan::where('bangunan', $rt->bangunan)->where('nama_ruangan', 'like', 'Kamar %')
                ->where('nama_ruangan', '!=', 'Kamar Wali Asrama')->get()
                ->sort(fn ($a, $b) => strnatcasecmp($a->nama_ruangan, $b->nama_ruangan))->values();
            if ($kamar->isEmpty()) { $this->warn("{$rt->bangunan}: belum ada kamar, dilewati."); continue; }

            if (PengadaanBarang::whereIn('ruangan_id', $kamar->pluck('id'))->exists()) {
                $this->warn("{$rt->bangunan}: kamarnya sudah berisi barang, dilewati supaya tidak dobel.");
                continue;
            }

            $nama = self::PER_KAMAR;
            if (str_starts_with($rt->bangunan, 'Asrama Guru')) $nama = array_merge($nama, self::PER_KAMAR_GURU);

            foreach ($nama as $barang) {
                $unit = BarangLabel::where('ruangan_id', $rt->id)
                    ->whereHas('pengadaan', fn ($q) => $q->where('nama_barang', $barang)->where('status', 'selesai')->where('ruangan_id', $rt->id))
                    ->orderBy('pengadaan_id')->orderBy('urutan')->get();
                $total = $unit->count();
                if ($total === 0) continue;

                $dasar = intdiv($total, $kamar->count());
                $sisa  = $total % $kamar->count();
                $pos = 0;
                foreach ($kamar as $i => $k) {
                    $n = $dasar + ($i < $sisa ? 1 : 0);
                    if ($n > 0) {
                        $rencana[] = ['rt' => $rt, 'kamar' => $k, 'barang' => $barang, 'unit' => $unit->slice($pos, $n)->values()];
                        $pos += $n;
                    }
                }
            }
        }

        if (!$rencana) { $this->info('Tidak ada yang perlu dipindahkan.'); return self::SUCCESS; }

        $this->table(['Bangunan', 'Kamar', 'Barang', 'Unit'],
            array_map(fn ($r) => [$r['rt']->bangunan, $r['kamar']->nama_ruangan, $r['barang'], $r['unit']->count()], $rencana));

        if (!$jalan) {
            $this->comment('Ini baru rencana, belum ada yang dipindah. Jalankan dengan --jalankan untuk memproses.');
            return self::SUCCESS;
        }
        if (!$this->confirm('Sudah backup database dan rencana di atas sudah dicek?')) return self::FAILURE;

        DB::transaction(function () use ($rencana) {
            foreach ($rencana as $r) {
                foreach ($r['unit']->groupBy('pengadaan_id') as $pid => $unit) {
                    $p = PengadaanBarang::lockForUpdate()->find($pid);
                    $n = $unit->count();
                    $catatan = "Dibagi ke {$r['kamar']->nama_ruangan} dari Ruang Tengah ({$r['rt']->bangunan})";

                    if ($n === (int) $p->jumlah) {
                        BarangLabel::whereIn('id', $unit->pluck('id'))->update(['ruangan_id' => $r['kamar']->id]);
                        $p->update(['ruangan_id' => $r['kamar']->id, 'keterangan' => trim(($p->keterangan ? $p->keterangan . "\n" : '') . $catatan)]);
                        continue;
                    }

                    $baru = PengadaanBarang::create([
                        'kode_pengadaan' => $this->kodeBaru(), 'barang_id' => $p->barang_id, 'nama_barang' => $p->nama_barang,
                        'kategori_id' => $p->kategori_id, 'ruangan_id' => $r['kamar']->id, 'gudang_asal_id' => $p->gudang_asal_id,
                        'jumlah' => $n, 'sumber_dana' => $p->sumber_dana, 'tanggal_pengadaan' => $p->tanggal_pengadaan,
                        'harga_satuan' => $p->harga_satuan, 'status' => 'selesai', 'keterangan' => "Pecahan {$p->kode_pengadaan}: {$catatan}",
                    ]);
                    BarangLabel::whereIn('id', $unit->pluck('id'))->update(['ruangan_id' => $r['kamar']->id, 'pengadaan_id' => $baru->id]);
                    $p->update(['jumlah' => $p->jumlah - $n, 'keterangan' => trim(($p->keterangan ? $p->keterangan . "\n" : '') . "{$n} unit {$catatan} (menjadi {$baru->kode_pengadaan})")]);
                }
            }
        });

        ActivityLog::catat('updated', 'Pengadaan', 'Membagi barang per-kamar asrama dari Ruang Tengah (sarpras:bagi-kamar)');
        $this->info('Selesai. Ini pembagian merata (perkiraan): petugas perlu mengoreksi per kamar bila ada yang tidak sesuai.');
        return self::SUCCESS;
    }

    private function kodeBaru(): string
    {
        $last = PengadaanBarang::orderByDesc('id')->first();
        $num = $last ? ((int) substr($last->kode_pengadaan, -3)) + 1 : 1;
        do {
            $kode = 'PGA-' . date('Y') . '-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
            $num++;
        } while (PengadaanBarang::where('kode_pengadaan', $kode)->exists());
        return $kode;
    }
}
