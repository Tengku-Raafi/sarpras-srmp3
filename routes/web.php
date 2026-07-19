<?php

use App\Http\Controllers\{
    AuthController,
    DashboardController,
    BarangController,
    LaporanKerusakanController,
    PeminjamanController,
    DistribusiController,
    LaporanController,
    PengadaanController,
    RuanganController,
    KategoriController,
    UserController,
    SchoolSettingController,
    ProfileController,
    LabelController
};
use Illuminate\Support\Facades\Route;

// ── PUBLIC ────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/errors/419-timeout', fn() => response(view('errors.419'), 419));
Route::get('/l/{id}', [LabelController::class, 'show'])->name('label.show');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Guest only — redirect ke dashboard kalau sudah login
Route::middleware(['guest'])->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')->name('login.post');
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
    Route::get('/register/guru',  [AuthController::class, 'showRegisterGuru'])->name('register.guru');
    Route::post('/register/guru', [AuthController::class, 'registerGuru'])->name('register.guru.store');
    Route::post('/password/check-email',  [AuthController::class, 'checkEmail'])
        ->middleware('throttle:6,1')->name('password.check-email');
    Route::post('/password/reset-direct', [AuthController::class, 'resetDirect'])
        ->middleware('throttle:6,1')->name('password.reset-direct');
});

// ── AUTH REQUIRED ─────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── PROFIL SENDIRI (semua role) ────────────────────────────
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');

    // ── RUANGAN ───────────────────────────────────────────────
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/ruangan/export/excel', [RuanganController::class, 'exportExcel'])->name('ruangan.export.excel');
        Route::get('/ruangan/export/pdf',   [RuanganController::class, 'exportPdf'])->name('ruangan.export.pdf');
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
    });

    // show HARUS setelah export & create
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');
    Route::get('/barang/{id}/cetak-label', [BarangController::class, 'printLabel'])->name('barang.print-label');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{id}',      [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{id}',   [BarangController::class, 'destroy'])->name('barang.destroy');
    });

    // ── LAPORAN KERUSAKAN ─────────────────────────────────────
    Route::middleware(['role:admin,pemohon'])->group(function () {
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
        Route::resource('kategori', KategoriController::class);

        // QR Print — HARUS sebelum resource users wildcard
        Route::get('/users/qr-print', fn() => view('users.qr-print', ['url' => route('register.guru')]))->name('users.qr-print');

        // Setting Sekolah
        Route::get('/school-setting', [SchoolSettingController::class, 'edit'])->name('school-setting.edit');
        Route::put('/school-setting', [SchoolSettingController::class, 'update'])->name('school-setting.update');

        // Laporan Kerusakan — static SEBELUM wildcard
        Route::get('/laporan-kerusakan/export/excel',      [LaporanKerusakanController::class, 'exportExcel'])->name('laporan-kerusakan.excel');
        Route::get('/laporan-kerusakan/{id}',              [LaporanKerusakanController::class, 'show'])->name('laporan-kerusakan.show');
        Route::get('/laporan-kerusakan/{id}/edit',         [LaporanKerusakanController::class, 'edit'])->name('laporan-kerusakan.edit');
        Route::put('/laporan-kerusakan/{id}',              [LaporanKerusakanController::class, 'update'])->name('laporan-kerusakan.update');
        Route::delete('/laporan-kerusakan/{id}',           [LaporanKerusakanController::class, 'destroy'])->name('laporan-kerusakan.destroy');
        Route::patch('/laporan-kerusakan/{id}/status',     [LaporanKerusakanController::class, 'updateStatus'])->name('laporan-kerusakan.status');
        Route::patch('/laporan-kerusakan/{id}/konfirmasi', [LaporanKerusakanController::class, 'konfirmasi'])->name('laporan-kerusakan.konfirmasi');
        Route::patch('/laporan-kerusakan/{id}/selesai',    [LaporanKerusakanController::class, 'selesai'])->name('laporan-kerusakan.selesai');

        // Pengadaan — static SEBELUM resource wildcard
        Route::get('/pengadaan/barang-by-kategori/{kategori_id}', [PengadaanController::class, 'barangByKategori'])->name('pengadaan.barangByKategori');
        Route::get('/pengadaan/export/excel', [PengadaanController::class, 'exportExcel'])->name('pengadaan.excel');
        Route::get('/pengadaan/export/pdf',   [PengadaanController::class, 'exportPdf'])->name('pengadaan.pdf');
        Route::resource('pengadaan', PengadaanController::class);
        Route::patch('/pengadaan/{id}/status', [PengadaanController::class, 'updateStatus'])->name('pengadaan.status');
        Route::get('/pengadaan/{id}/cetak-label', [PengadaanController::class, 'printLabel'])->name('pengadaan.print-label');

        // Laporan rekap
        Route::get('/laporan',              [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-pdf',   [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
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

        Route::get('/peminjaman-barang',         [PeminjamanController::class, 'indexGuru'])->name('peminjaman-barang.index');
        Route::get('/peminjaman-barang/create',  [PeminjamanController::class, 'createGuru'])->name('peminjaman-barang.create');
        Route::post('/peminjaman-barang',        [PeminjamanController::class, 'storeGuru'])->name('peminjaman-barang.store');
        Route::get('/peminjaman-barang/{id}',    [PeminjamanController::class, 'showGuru'])->name('peminjaman-barang.show');
        Route::delete('/peminjaman-barang/{id}', [PeminjamanController::class, 'destroyGuru'])->name('peminjaman-barang.destroy');
    });

    // ── ADMIN ─────────────────────────────────────────────────
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/konfirmasi-laporan',                [LaporanKerusakanController::class, 'indexWakil'])->name('konfirmasi-laporan.index');
        Route::get('/konfirmasi-laporan/{id}',           [LaporanKerusakanController::class, 'showWakil'])->name('konfirmasi-laporan.show');
        Route::patch('/konfirmasi-laporan/{id}',         [LaporanKerusakanController::class, 'konfirmasi'])->name('konfirmasi-laporan.konfirmasi');
        Route::patch('/konfirmasi-laporan/{id}/selesai', [LaporanKerusakanController::class, 'selesai'])->name('konfirmasi-laporan.selesai');
    });

    // ── ADMIN (dulu khusus wakil kepala, sekarang disamakan) ───
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/laporan-sarpras',              [LaporanController::class, 'indexWakil'])->name('laporan-sarpras.index');
        Route::get('/laporan-sarpras/export-pdf',   [LaporanController::class, 'exportPdf'])->name('laporan-sarpras.pdf');
        Route::get('/laporan-sarpras/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan-sarpras.excel');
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