# Sistem Informasi Sarpras SRMP 3 Pekanbaru
## Panduan Instalasi

---

### ⚙️ Prasyarat
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk asset bundling)

---

### 🚀 Langkah Setup

**1. Buat proyek Laravel baru**
```bash
composer create-project laravel/laravel sarpras-srmp3
cd sarpras-srmp3
```

**2. Copy semua file dari zip ini ke dalam proyek**
```bash
# Salin isi zip ke direktori sarpras-srmp3/
# PENTING: Timpa file yang sudah ada (routes/web.php, bootstrap/app.php, dll)
```

**3. Konfigurasi .env**
```env
DB_DATABASE=sarpras_srmp3
DB_USERNAME=root
DB_PASSWORD=
```

**4. Install package wajib**
```bash
composer require barryvdh/laravel-dompdf
```

**5. Jalankan migrasi**
```bash
php artisan migrate
```

**6. Jalankan seeder (data dummy)**
```bash
php artisan db:seed
```

**7. Buat symlink storage**
```bash
php artisan storage:link
```

**8. Jalankan server**
```bash
php artisan serve
```

Buka: `http://localhost:8000`

---

### 🔐 Akun Default

| Email                      | Password  | Role             |
|---------------------------|-----------|------------------|
| petugas@srmp3.sch.id      | password  | Petugas Sarpras  |
| wakil@srmp3.sch.id        | password  | Wakil Kepala     |
| guru@srmp3.sch.id         | password  | Guru             |
| ali@srmp3.sch.id          | password  | Guru             |

---

### 📦 Struktur Modul

| Modul                  | Petugas Sarpras | Guru | Wakil Kepala |
|-----------------------|:-:|:-:|:-:|
| Dashboard              | ✅ | ✅ | ✅ |
| Data Barang            | CRUD | Read | Read |
| Data Ruangan           | CRUD | - | - |
| Laporan Kerusakan      | CRUD + Status | Buat + Own | Konfirmasi |
| Peminjaman Barang      | Kelola + Konfirmasi | Ajukan + Own | - |
| Distribusi Barang      | CRUD | - | - |
| Jadwal Pemeliharaan    | CRUD | - | - |
| Pengadaan Barang       | CRUD | - | - |
| Laporan PDF/Excel      | ✅ | - | ✅ |

---

### 🗂️ Teknologi
- **Backend**: Laravel 10/11 (PHP 8.2+)
- **Frontend**: Blade + Custom CSS (matching Figma design)
- **Database**: MySQL
- **Charts**: Chart.js CDN
- **PDF Export**: barryvdh/laravel-dompdf

---

### ⚠️ Catatan Laravel 10 vs 11

**Laravel 11** → Gunakan `bootstrap/app.php` yang sudah disediakan.

**Laravel 10** → Tambahkan di `app/Http/Kernel.php`:
```php
protected $middlewareAliases = [
    // ... yang sudah ada ...
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
```

---

### 🎨 Design System
- **Sidebar**: `#1B2537` (dark navy)
- **Primary**: `#C0392B` (red)
- **Background**: `#F5F6FA`
- **Status Badges**: Baik=green, Perlu Perbaikan=yellow, Rusak=red

---

Dibuat untuk proyek akhir oleh: Tengku Muhamad Raafi
Kampus: [Nama Kampus]
Tahun: 2025
