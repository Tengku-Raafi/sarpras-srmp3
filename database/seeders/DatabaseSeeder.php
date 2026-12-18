<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DistribusiBarang;
use App\Models\JadwalPemeliharaan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\PeminjamanBarang;
use App\Models\PeminjamanItem;
use App\Models\PengadaanBarang;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh di bawah berpassword "password": jangan pernah dibuat di server asli
        if (app()->isProduction()) {
            $this->command?->warn('Seeder contoh dilewati di produksi.');
            return;
        }

        // ── Users ─────────────────────────────────────────────
        $petugas = User::create([
            'name' => 'Rudi Hartono',
            'email' => 'petugas@srmp3.sch.id',
            'password' => Hash::make('password'),
            'role' => 'petugas_sarpras',
        ]);
        $wakil = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'wakil@srmp3.sch.id',
            'password' => Hash::make('password'),
            'role' => 'wakil_kepala',
        ]);
        $guru = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'guru@srmp3.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        $guru2 = User::create([
            'name' => 'Ali Hasan',
            'email' => 'ali@srmp3.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // ── Kategori ───────────────────────────────────────────
        $cats = collect(['Mebel', 'Elektronik', 'Alat Tulis', 'Accessoris', 'Peralatan Kebersihan'])
            ->map(fn($n) => Kategori::create(['nama_kategori' => $n]));

        // ── Ruangan ────────────────────────────────────────────
        $ruangans = [
            ['kode_ruangan' => 'KLS-A1', 'nama_ruangan' => 'Kelas A1', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'KLS-B1', 'nama_ruangan' => 'Kelas B1', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'KLS-C1', 'nama_ruangan' => 'Kelas C1', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'LAB-KOMP', 'nama_ruangan' => 'Lab Komputer 1', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'KTR-GURU', 'nama_ruangan' => 'Kantor Guru', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'PERP', 'nama_ruangan' => 'Perpustakaan', 'jenis' => 'sekolah'],
            ['kode_ruangan' => 'ASR-A', 'nama_ruangan' => 'Asrama A', 'jenis' => 'asrama'],
            ['kode_ruangan' => 'ASR-B', 'nama_ruangan' => 'Asrama B', 'jenis' => 'asrama'],
            ['kode_ruangan' => 'ASR-C', 'nama_ruangan' => 'Asrama C', 'jenis' => 'asrama'],
        ];
        $ruanganModels = collect($ruangans)->map(fn($r) => Ruangan::create($r));

        // ── Barang ─────────────────────────────────────────────
        $barangData = [
            ['BRG-2025-001','Meja Bundar',0,0,'baik',30,'2025-08-02'],
            ['BRG-2025-002','Proyektor Epson X500',1,3,'perlu_perbaikan',3,'2025-08-05'],
            ['BRG-2025-003','Kursi Belajar Siswa',0,0,'rusak',40,'2025-08-09'],
            ['BRG-2025-004','Printer Canon Pixma',1,4,'perlu_perbaikan',10,'2025-08-09'],
            ['BRG-2025-005','Meja Belajar Siswa',0,1,'baik',50,'2025-08-09'],
            ['BRG-2025-006','Rak Buku',0,5,'baik',15,'2025-08-19'],
            ['BRG-2025-007','Lemari',0,4,'perlu_perbaikan',10,'2025-08-25'],
            ['BRG-2025-008','Karpet Merah',3,6,'baik',3,'2025-09-03'],
            ['BRG-2025-009','Papan Tulis',2,2,'baik',6,'2025-09-20'],
            ['BRG-2025-010','Vas Bunga',3,7,'rusak',35,'2025-10-01'],
            ['BRG-2025-011','Komputer Core i5',1,3,'baik',15,'2025-09-01'],
            ['BRG-2025-012','AC Daikin 1PK',1,4,'baik',8,'2025-09-15'],
            ['BRG-2025-013','Kursi Guru',0,4,'baik',20,'2025-09-20'],
            ['BRG-2025-014','Lemari Arsip',0,4,'baik',5,'2025-10-05'],
            ['BRG-2025-015','Kipas Angin',1,6,'perlu_perbaikan',12,'2025-10-10'],
        ];
        $barangs = collect($barangData)->map(fn($d) => Barang::create([
            'kode_barang' => $d[0], 'nama_barang' => $d[1],
            'kategori_id' => $cats[$d[2]]->id,
            'ruangan_id'  => $ruanganModels[$d[3]]->id,
            'kondisi'     => $d[4], 'jumlah' => $d[5], 'tanggal_masuk' => $d[6],
        ]));

        // ── Laporan Kerusakan ──────────────────────────────────
        $laporanData = [
            ['LPR-2025-001',$barangs[0]->id,$guru->id,'Kaki meja patah',10,'selesai','2025-09-02','2025-09-10'],
            ['LPR-2025-002',$barangs[1]->id,$guru2->id,'Proyektor tidak menyala',1,'diproses','2025-10-01',null],
            ['LPR-2025-003',$barangs[2]->id,$guru->id,'Sandaran kursi patah',15,'selesai','2025-09-09','2025-09-20'],
            ['LPR-2025-004',$barangs[3]->id,$guru->id,'Paper jam terus menerus',1,'menunggu','2025-09-09',null],
            ['LPR-2025-005',$barangs[9]->id,$guru2->id,'Vas retak dan bocor',5,'selesai','2025-09-09','2025-09-15'],
            ['LPR-2025-006',$barangs[14]->id,$guru->id,'Baling-baling goyang',3,'ditunda','2025-11-01',null],
        ];
        foreach ($laporanData as $l) {
            LaporanKerusakan::create([
                'kode_laporan'        => $l[0], 'barang_id' => $l[1], 'pelapor_id' => $l[2],
                'deskripsi_kerusakan' => $l[3], 'jumlah_rusak' => $l[4],
                'status'              => $l[5], 'tanggal_lapor' => $l[6], 'tanggal_selesai' => $l[7],
            ]);
        }

        // ── Peminjaman ─────────────────────────────────────────
        $pinjamData = [
            ['PJM-2025-001','Seminar Alumni','2025-10-02','2025-10-05','selesai'],
            ['PJM-2025-002','Perpisahan Kelas 9','2025-10-11','2025-10-14','selesai'],
            ['PJM-2025-003','Tabligh Akbar','2025-10-12','2025-10-15','selesai'],
            ['PJM-2025-004','Ramadhan','2025-10-14','2025-10-15','batal'],
            ['PJM-2025-005','Buka Bersama','2025-10-15','2025-10-20','selesai'],
            ['PJM-2025-006','Mabid','2025-10-15','2025-10-20','disetujui'],
            ['PJM-2025-007','Fun Day','2025-10-28','2025-10-30','menunggu'],
        ];
        foreach ($pinjamData as $p) {
            $peminjaman = PeminjamanBarang::create([
                'kode_peminjaman' => $p[0], 'peminjam_id' => $guru->id,
                'nama_kegiatan' => $p[1], 'tanggal_pinjam' => $p[2],
                'tanggal_kembali' => $p[3], 'status' => $p[4],
            ]);
            PeminjamanItem::create(['peminjaman_id' => $peminjaman->id, 'barang_id' => $barangs[0]->id, 'jumlah' => 10]);
        }

        // ── Distribusi ─────────────────────────────────────────
        $distData = [
            ['PGD-2025-001',$barangs[4]->id,0,20,'2025-09-02'],
            ['PGD-2025-002',$barangs[12]->id,4,10,'2025-09-05'],
            ['PGD-2025-003',$barangs[4]->id,1,20,'2025-09-09'],
            ['PGD-2025-004',$barangs[8]->id,2,2,'2025-09-09'],
            ['PGD-2025-005',$barangs[7]->id,6,5,'2025-09-09'],
            ['PGD-2025-006',$barangs[5]->id,5,8,'2025-09-19'],
        ];
        foreach ($distData as $d) {
            DistribusiBarang::create([
                'kode_distribusi'  => $d[0], 'barang_id' => $d[1],
                'ruangan_id'       => $ruanganModels[$d[2]]->id, 'jumlah' => $d[3],
                'tanggal_distribusi' => $d[4], 'petugas_id' => $petugas->id,
            ]);
        }

        // ── Jadwal Pemeliharaan ────────────────────────────────
        JadwalPemeliharaan::insert([
            ['nama_pemeliharaan'=>'Servis Proyektor Lab','barang_id'=>$barangs[1]->id,'ruangan_id'=>null,'jenis'=>'rutin','tanggal_mulai'=>'2025-11-01','tanggal_selesai'=>'2025-11-03','penanggung_jawab'=>'Ahmad Fauzi','status'=>'aktif','catatan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama_pemeliharaan'=>'Pembersihan Kelas A1','barang_id'=>null,'ruangan_id'=>$ruanganModels[0]->id,'jenis'=>'rutin','tanggal_mulai'=>'2025-11-05','tanggal_selesai'=>'2025-11-05','penanggung_jawab'=>'Ali Hasan','status'=>'selesai','catatan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama_pemeliharaan'=>'Perbaikan AC Kantor','barang_id'=>$barangs[11]->id,'ruangan_id'=>null,'jenis'=>'insidental','tanggal_mulai'=>'2025-11-10','tanggal_selesai'=>null,'penanggung_jawab'=>'Teknisi Eksternal','status'=>'aktif','catatan'=>'Menunggu teknisi','created_at'=>now(),'updated_at'=>now()],
        ]);

        // ── Pengadaan ──────────────────────────────────────────
        PengadaanBarang::insert([
            ['kode_pengadaan'=>'PGA-2025-001','nama_barang'=>'Kursi Siswa Baru','kategori_id'=>$cats[0]->id,'jumlah'=>50,'sumber_dana'=>'BOS','tanggal_pengadaan'=>'2025-10-01','harga_satuan'=>350000,'status'=>'selesai','keterangan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['kode_pengadaan'=>'PGA-2025-002','nama_barang'=>'Laptop Guru','kategori_id'=>$cats[1]->id,'jumlah'=>5,'sumber_dana'=>'APBN','tanggal_pengadaan'=>'2025-10-15','harga_satuan'=>8500000,'status'=>'disetujui','keterangan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['kode_pengadaan'=>'PGA-2025-003','nama_barang'=>'Papan Tulis Whiteboard','kategori_id'=>$cats[2]->id,'jumlah'=>10,'sumber_dana'=>'BOS','tanggal_pengadaan'=>'2025-11-01','harga_satuan'=>450000,'status'=>'diajukan','keterangan'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
