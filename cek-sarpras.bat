@echo off
set PASS=0
set FAIL=0

echo ================================
echo  CEK FILE SARPRAS SRMP3
echo ================================
echo.

call :cek "app\Http\Controllers\AuthController.php"
call :cek "app\Http\Controllers\DashboardController.php"
call :cek "app\Http\Controllers\BarangController.php"
call :cek "app\Http\Controllers\LaporanKerusakanController.php"
call :cek "app\Http\Controllers\PeminjamanController.php"
call :cek "app\Http\Controllers\DistribusiController.php"
call :cek "app\Http\Controllers\JadwalController.php"
call :cek "app\Http\Controllers\PengadaanController.php"
call :cek "app\Http\Controllers\RuanganController.php"
call :cek "app\Http\Controllers\KategoriController.php"
call :cek "app\Http\Controllers\LaporanController.php"
call :cek "app\Http\Middleware\RoleMiddleware.php"
call :cek "app\Models\User.php"
call :cek "app\Models\Barang.php"
call :cek "app\Models\Kategori.php"
call :cek "app\Models\Ruangan.php"
call :cek "app\Models\LaporanKerusakan.php"
call :cek "app\Models\PeminjamanBarang.php"
call :cek "app\Models\PeminjamanItem.php"
call :cek "app\Models\DistribusiBarang.php"
call :cek "app\Models\JadwalPemeliharaan.php"
call :cek "app\Models\PengadaanBarang.php"
call :cek "database\migrations\2024_01_01_000000_modify_users_table.php"
call :cek "database\migrations\2024_01_01_000001_create_kategoris_table.php"
call :cek "database\migrations\2024_01_01_000002_create_ruangans_table.php"
call :cek "database\migrations\2024_01_01_000003_create_barangs_table.php"
call :cek "database\migrations\2024_01_01_000004_create_laporan_kerusakans_table.php"
call :cek "database\migrations\2024_01_01_000005_create_peminjaman_tables.php"
call :cek "database\migrations\2024_01_01_000006_create_supporting_tables.php"
call :cek "database\seeders\DatabaseSeeder.php"
call :cek "routes\web.php"
call :cek "public\css\app.css"
call :cek "bootstrap\app.php"
call :cek "resources\views\layouts\app.blade.php"
call :cek "resources\views\layouts\auth.blade.php"
call :cek "resources\views\auth\login.blade.php"
call :cek "resources\views\dashboard\index.blade.php"
call :cek "resources\views\barang\index.blade.php"
call :cek "resources\views\barang\create.blade.php"
call :cek "resources\views\barang\edit.blade.php"
call :cek "resources\views\barang\show.blade.php"
call :cek "resources\views\laporan-kerusakan\index.blade.php"
call :cek "resources\views\laporan-kerusakan\create.blade.php"
call :cek "resources\views\laporan-kerusakan\edit.blade.php"
call :cek "resources\views\laporan-kerusakan\show.blade.php"
call :cek "resources\views\laporan-kerusakan\index-guru.blade.php"
call :cek "resources\views\laporan-kerusakan\create-guru.blade.php"
call :cek "resources\views\laporan-kerusakan\edit-guru.blade.php"
call :cek "resources\views\laporan-kerusakan\index-wakil.blade.php"
call :cek "resources\views\laporan-kerusakan\show-wakil.blade.php"
call :cek "resources\views\peminjaman\index.blade.php"
call :cek "resources\views\peminjaman\show.blade.php"
call :cek "resources\views\peminjaman\index-guru.blade.php"
call :cek "resources\views\peminjaman\create-guru.blade.php"
call :cek "resources\views\peminjaman\show-guru.blade.php"
call :cek "resources\views\distribusi\index.blade.php"
call :cek "resources\views\distribusi\create.blade.php"
call :cek "resources\views\distribusi\edit.blade.php"
call :cek "resources\views\distribusi\show.blade.php"
call :cek "resources\views\jadwal\index.blade.php"
call :cek "resources\views\jadwal\create.blade.php"
call :cek "resources\views\jadwal\edit.blade.php"
call :cek "resources\views\jadwal\show.blade.php"
call :cek "resources\views\pengadaan\index.blade.php"
call :cek "resources\views\pengadaan\create.blade.php"
call :cek "resources\views\pengadaan\edit.blade.php"
call :cek "resources\views\pengadaan\show.blade.php"
call :cek "resources\views\ruangan\index.blade.php"
call :cek "resources\views\ruangan\create.blade.php"
call :cek "resources\views\ruangan\edit.blade.php"
call :cek "resources\views\ruangan\show.blade.php"
call :cek "resources\views\kategori\index.blade.php"
call :cek "resources\views\kategori\create.blade.php"
call :cek "resources\views\kategori\edit.blade.php"
call :cek "resources\views\laporan\index.blade.php"
call :cek "resources\views\laporan\index-wakil.blade.php"
call :cek "resources\views\laporan\pdf.blade.php"
call :cek "resources\views\partials\pagination.blade.php"

echo.
echo ================================
echo  HASIL: %PASS% OK  /  %FAIL% HILANG
echo ================================
echo.

if %FAIL%==0 (
    echo Semua file lengkap. Jalankan:
    echo   php artisan route:list
    echo   php artisan migrate:status
) else (
    echo Ada %FAIL% file yang hilang.
    echo Extract ulang zip ke folder ini.
)
echo.
pause
goto :eof

:cek
if exist "%~1" (
    echo [OK]     %~1
    set /a PASS+=1
) else (
    echo [HILANG] %~1
    set /a FAIL+=1
)
goto :eof
