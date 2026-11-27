# SuaraDesa — Sistem Pengaduan Masyarakat (Laravel)

Web pengaduan warga desa: warga melapor (dengan foto), admin menindaklanjuti, dan semua bisa dilacak lewat nomor tiket.

## Fitur

**Publik**
- Landing page, statistik, kategori, pengaduan terbaru
- Lacak pengaduan dengan nomor tiket (tanpa login)

**Warga**
- Daftar / login
- Buat pengaduan + upload foto (preview sebelum kirim)
- Lihat daftar & detail pengaduan sendiri, filter status
- Lihat tanggapan petugas

**Admin**
- Dashboard: statistik + grafik (Chart.js)
- Kelola pengaduan: cari, filter status/kategori, ubah status, beri tanggapan, hapus
- Kelola kategori (tambah / ubah / hapus)

## Prasyarat

- PHP 8.2+ dan Composer
- MySQL (XAMPP / Laragon) atau SQLite
- VS Code (ekstensi disarankan: *Laravel Blade Snippets*, *PHP Intelephense*)

## Cara Instalasi

### 1. Buat project Laravel baru

```bash
composer create-project laravel/laravel pengaduan-desa
cd pengaduan-desa
```

### 2. Salin file dari folder ini

Salin (timpa) semua isi folder `pengaduan-desa/` hasil download ini ke project Laravel Anda. Struktur yang ditambahkan/ditimpa:

```
app/Http/Controllers/        (AuthController, HomeController, ComplaintController, Admin/*)
app/Http/Middleware/AdminMiddleware.php
app/Models/                  (User, Category, Complaint, ComplaintResponse)
app/Providers/AppServiceProvider.php
bootstrap/app.php
database/migrations/         (4 file migration 2026_01_01_*)
database/seeders/DatabaseSeeder.php
public/css/style.css
resources/views/             (layouts, auth, complaints, admin, home, track)
routes/web.php
```

> Migration bawaan Laravel untuk tabel `users` **jangan dihapus**. Migration baru (`add_role_to_users_table`) hanya *menambah* kolom `role`, `phone`, dan `address` ke tabel tersebut.

### 3. Atur database di `.env`

MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_desa
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `pengaduan_desa` di phpMyAdmin terlebih dulu. (Atau pakai SQLite: biarkan `DB_CONNECTION=sqlite` bawaan Laravel.)

Tambahkan juga di `.env` agar tanggal tampil berbahasa Indonesia:

```
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```

### 4. Jalankan migrasi, seeder, dan storage link

```bash
php artisan migrate --seed
php artisan storage:link
```

`storage:link` wajib agar foto pengaduan bisa tampil.

### 5. Jalankan server

```bash
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Demo

| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@desa.test | password |
| Warga | warga@desa.test | password |

## Alur Database

```
users ──< complaints >── categories
              │
              └──< complaint_responses >── users (admin)
```

- `complaints.status`: `pending` → `diproses` → `selesai` / `ditolak`
- `complaints.ticket`: dibuat otomatis (contoh `ADU-20261011-AB12`)

## Penjelasan Singkat untuk Presentasi

1. **Masalah:** warga sulit melapor dan tidak tahu status laporannya; laporan lewat chat/lisan mudah hilang.
2. **Solusi:** pengaduan online dengan nomor tiket, foto bukti, status bertahap, dan tanggapan petugas.
3. **Teknis:** Laravel MVC, Eloquent relasi (1-N), autentikasi session, middleware role admin, validasi form, upload file, Chart.js.

## Ide Pengembangan Lanjutan

- Notifikasi email saat status berubah
- Export laporan ke PDF/Excel
- Peta lokasi (Leaflet)
- Verifikasi email
