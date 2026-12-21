<?php

use App\Http\Controllers\{
    AuthController,
    DashboardController,
    BarangController,
    LaporanKerusakanController,
    PeminjamanController,
    LaporanController,
    PengadaanController,
    PerpindahanBarangController,
    RuanganController,
    KategoriController,
    UserController,
    SchoolSettingController,
    GudangController,
    ProfileController,
    LabelController,
    ActivityLogController,
    ChatController
};
use Illuminate\Support\Facades\Route;

// ── PUBLIC ────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/errors/419-timeout', fn() => response(view('errors.419'), 419));
Route::get('/l/{id}', [LabelController::class, 'show'])
    ->middleware('throttle:60,1')->name('label.show');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Guest only — redirect ke dashboard kalau sudah login
Route::middleware(['guest'])->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')->name('login.post');
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetRequestController::class, 'store'])
        ->middleware('throttle:5,10')->name('password.request.store');
    Route::get('/register/guru',  [AuthController::class, 'showRegisterGuru'])->name('register.guru');
    Route::post('/register/guru', [AuthController::class, 'registerGuru'])
        ->middleware('throttle:5,1')->name('register.guru.store');
});

// ── AUTH REQUIRED ─────────────────────────────────────────────
Route::middleware(['auth', 'account.ready'])->group(function () {

    Route::get('/chat',  [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');
    Route::post('/chat/{message}/react', [ChatController::class, 'react'])->middleware('throttle:90,1')->name('chat.react');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── PROFIL SENDIRI (semua role) ────────────────────────────
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/foto',   [ProfileController::class, 'updateFoto'])->middleware('throttle:20,1')->name('profile.foto');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyFoto'])->name('profile.foto.destroy');

    // ── RUANGAN ───────────────────────────────────────────────
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/ruangan/export/excel',    [RuanganController::class, 'exportExcel'])->name('ruangan.export.excel');
        Route::get('/ruangan/export/pdf',      [RuanganController::class, 'exportPdf'])->name('ruangan.export.pdf');
        Route::get('/ruangan/export/dbr-all',  [RuanganController::class, 'exportDbrAll'])->name('ruangan.export.dbr.all');
        Route::get('/ruangan/{id}/export/dbr', [RuanganController::class, 'exportDbr'])->name('ruangan.export.dbr');
        Route::get('/ruangan/create',    [RuanganController::class, 'create'])->name('ruangan.create');
        Route::post('/ruangan',          [RuanganController::class, 'store'])->name('ruangan.store');
        Route::get('/ruangan/{id}/edit', [RuanganController::class, 'edit'])->name('ruangan.edit');
        Route::put('/ruangan/{id}',      [RuanganController::class, 'update'])->name('ruangan.update');
        Route::delete('/ruangan/{id}',   [RuanganController::class, 'destroy'])->name('ruangan.destroy');
    });

    Route::get('/ruangan/{id}', [RuanganController::class, 'show'])->name('ruangan.show');

    // ── BARANG ────────────────────────────────────────────────
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/barang/export/excel', [BarangController::class, 'exportExcel'])->name('barang.export.excel');
        Route::get('/barang/export/pdf',   [BarangController::class, 'exportPdf'])->name('barang.export.pdf');
        Route::get('/barang/create',       [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang',             [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/nomor-label',  [BarangController::class, 'nomorLabel'])->name('barang.nomor-label');
    });

    // show HARUS setelah export & create
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{id}',      [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{id}',   [BarangController::class, 'destroy'])->name('barang.destroy');
        Route::get('/barang/{id}/cetak-label', [BarangController::class, 'printLabel'])->name('barang.print-label');
    });

    // ── LAPORAN KERUSAKAN ─────────────────────────────────────
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])->name('laporan-kerusakan.index');
    });

    // Export PDF — semua role
    Route::middleware(['role:admin,pemohon'])->group(function () {
        Route::get('/peminjaman/export/pdf',        [PeminjamanController::class, 'exportPdf'])->name('peminjaman.pdf');
        Route::get('/peminjaman/{id}/pdf',          [PeminjamanController::class, 'exportPdfSingle'])->name('peminjaman.pdf.single');
        Route::get('/laporan-kerusakan/export/pdf', [LaporanKerusakanController::class, 'exportPdf'])->name('laporan-kerusakan.pdf');
        Route::get('/laporan-kerusakan/{id}/pdf',   [LaporanKerusakanController::class, 'exportPdfSingle'])->name('laporan-kerusakan.pdf.single');
    });

    // ── ADMIN (petugas sarpras / wakil kepala / administrator) ─
    Route::middleware(['role:admin'])->group(function () {

        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/reset-requests/{id}/proses',  [\App\Http\Controllers\PasswordResetRequestController::class, 'proses'])->name('users.reset.proses');
        Route::post('/users/reset-requests/{id}/abaikan', [\App\Http\Controllers\PasswordResetRequestController::class, 'abaikan'])->name('users.reset.abaikan');
        // Mitra penyalur (tabel kategoris)
        Route::resource('kategori', KategoriController::class)->except(['show']);

        // QR Print — HARUS sebelum resource users wildcard
        Route::get('/users/qr-print', fn() => view('users.qr-print', ['url' => route('register.guru')]))->name('users.qr-print');

        // Setting Sekolah
        Route::get('/school-setting', [SchoolSettingController::class, 'edit'])->name('school-setting.edit');
        Route::put('/school-setting', [SchoolSettingController::class, 'update'])->name('school-setting.update');

        // Kelola Gudang — menu Input Gudang & Mitra
        Route::get('/gudang',             [GudangController::class, 'index'])->name('gudang.index');
        Route::get('/gudang/create',      [GudangController::class, 'create'])->name('gudang.create');
        Route::get('/gudang/{id}/edit',   [GudangController::class, 'edit'])->name('gudang.edit');
        Route::get('/gudang/{id}',        [GudangController::class, 'show'])->name('gudang.show');
        Route::post('/gudang',            [GudangController::class, 'store'])->name('gudang.store');
        Route::put('/gudang/{id}',        [GudangController::class, 'update'])->name('gudang.update');
        Route::delete('/gudang/{id}',     [GudangController::class, 'destroy'])->name('gudang.destroy');

        // Laporan Kerusakan — static SEBELUM wildcard
        Route::get('/laporan-kerusakan/export/excel',      [LaporanKerusakanController::class, 'exportExcel'])->name('laporan-kerusakan.excel');
        Route::get('/laporan-kerusakan/{id}',              [LaporanKerusakanController::class, 'show'])->name('laporan-kerusakan.show');
        Route::get('/laporan-kerusakan/{id}/edit',         [LaporanKerusakanController::class, 'edit'])->name('laporan-kerusakan.edit');
        Route::put('/laporan-kerusakan/{id}',              [LaporanKerusakanController::class, 'update'])->name('laporan-kerusakan.update');
        Route::delete('/laporan-kerusakan/{id}',           [LaporanKerusakanController::class, 'destroy'])->name('laporan-kerusakan.destroy');
        Route::patch('/laporan-kerusakan/{id}/status',     [LaporanKerusakanController::class, 'updateStatus'])->name('laporan-kerusakan.status');
        Route::patch('/laporan-kerusakan/{id}/konfirmasi', [LaporanKerusakanController::class, 'konfirmasi'])->name('laporan-kerusakan.konfirmasi');
        Route::patch('/laporan-kerusakan/{id}/rusak-total', [LaporanKerusakanController::class, 'rusakTotal'])->name('laporan-kerusakan.rusak-total');
        Route::patch('/laporan-kerusakan/{id}/selesai',    [LaporanKerusakanController::class, 'selesai'])->name('laporan-kerusakan.selesai');

        // Pengadaan — static SEBELUM resource wildcard
        Route::get('/pengadaan/barang-by-kategori/{kategori_id}/{gudang_id}', [PengadaanController::class, 'barangByKategori'])->name('pengadaan.barangByKategori');
        Route::get('/pengadaan/export/excel', [PengadaanController::class, 'exportExcel'])->name('pengadaan.excel');
        Route::get('/pengadaan/export/pdf',   [PengadaanController::class, 'exportPdf'])->name('pengadaan.pdf');
        Route::resource('pengadaan', PengadaanController::class);
        Route::patch('/pengadaan/{id}/status', [PengadaanController::class, 'updateStatus'])->name('pengadaan.status');
        Route::get('/pengadaan/{id}/cetak-label', [PengadaanController::class, 'printLabel'])->name('pengadaan.print-label');
        Route::get('/pengadaan/{id}/pindah',  [PerpindahanBarangController::class, 'create'])->name('pengadaan.pindah');
        Route::post('/pengadaan/{id}/pindah', [PerpindahanBarangController::class, 'store'])->name('pengadaan.pindah.store');

        // Laporan rekap
        Route::get('/laporan',              [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-pdf',   [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

        // Riwayat Aktivitas
        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
    });

    // ── PEMOHON (guru / wali / staff) ───────────────────────
    Route::middleware(['role:pemohon'])->group(function () {

        Route::get('/pengajuan-laporan',           [LaporanKerusakanController::class, 'indexGuru'])->name('pengajuan-laporan.index');
        Route::get('/pengajuan-laporan/create',    [LaporanKerusakanController::class, 'createGuru'])->name('pengajuan-laporan.create');
        Route::post('/pengajuan-laporan',          [LaporanKerusakanController::class, 'storeGuru'])->name('pengajuan-laporan.store');
        Route::get('/pengajuan-laporan/barang-by-ruangan/{ruangan_id}', [LaporanKerusakanController::class, 'barangByRuangan'])->name('pengajuan-laporan.barangByRuangan');
        Route::get('/pengajuan-laporan/labels-by-barang/{barang_id}/{ruangan_id}',   [LaporanKerusakanController::class, 'labelsByBarang'])->name('pengajuan-laporan.labelsByBarang');
        Route::get('/pengajuan-laporan/{id}',      [LaporanKerusakanController::class, 'showGuru'])->name('pengajuan-laporan.show');
        Route::get('/pengajuan-laporan/{id}/edit', [LaporanKerusakanController::class, 'editGuru'])->name('pengajuan-laporan.edit');
        Route::put('/pengajuan-laporan/{id}',      [LaporanKerusakanController::class, 'updateGuru'])->name('pengajuan-laporan.update');
        Route::delete('/pengajuan-laporan/{id}',   [LaporanKerusakanController::class, 'destroyGuru'])->name('pengajuan-laporan.destroy');
        Route::post('/pengajuan-laporan/{id}/ingatkan', [LaporanKerusakanController::class, 'ingatkanGuru'])->middleware('throttle:10,1')->name('pengajuan-laporan.ingatkan');

        Route::get('/peminjaman-barang',         [PeminjamanController::class, 'indexGuru'])->name('peminjaman-barang.index');
        Route::get('/peminjaman-barang/create',  [PeminjamanController::class, 'createGuru'])->name('peminjaman-barang.create');
        Route::post('/peminjaman-barang',        [PeminjamanController::class, 'storeGuru'])->name('peminjaman-barang.store');
        Route::get('/peminjaman-barang/{id}',    [PeminjamanController::class, 'showGuru'])->name('peminjaman-barang.show');
        Route::delete('/peminjaman-barang/{id}', [PeminjamanController::class, 'destroyGuru'])->name('peminjaman-barang.destroy');
        Route::post('/peminjaman-barang/{id}/ingatkan', [PeminjamanController::class, 'ingatkan'])->middleware('throttle:10,1')->name('peminjaman-barang.ingatkan');
    });

    // ── ADMIN ─────────────────────────────────────────────────
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/peminjaman/export/excel',  [PeminjamanController::class, 'exportExcel'])->name('peminjaman.excel');
        Route::get('/peminjaman',               [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{id}',          [PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::patch('/peminjaman/{id}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');
        Route::delete('/peminjaman/{id}',       [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });

});