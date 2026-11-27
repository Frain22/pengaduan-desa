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

## Alur Database

```
users ──< complaints >── categories
              │
              └──< complaint_responses >── users (admin)
```

- `complaints.status`: `pending` → `diproses` → `selesai` / `ditolak`
- `complaints.ticket`: dibuat otomatis (contoh `ADU-20261011-AB12`)

## Panduan Presentasi dan Penjelasan Kode

### Alur presentasi

Susun presentasi dengan urutan berikut. Sesuaikan durasi dan formatnya dengan ketentuan kampus.

1. **Judul dan latar belakang:** jelaskan bahwa pengaduan melalui lisan atau chat bisa sulit dicatat dan dilacak.
2. **Masalah dan tujuan:** terangkan kebutuhan warga untuk mengirim laporan serta mengetahui tindak lanjutnya.
3. **Solusi dan fitur:** perkenalkan SuaraDesa, termasuk pengaduan berkategori, foto pendukung, nomor tiket, status, dan tanggapan petugas.
4. **Alur sistem:** tunjukkan perjalanan laporan dari warga mengirim pengaduan hingga admin memperbarui status.
5. **Teknologi dan rancangan data:** jelaskan Laravel dengan pola MVC, relasi Eloquent, autentikasi, dan pembatasan akses admin.
6. **Implementasi:** bahas potongan kode yang mendukung alur utama, bukan setiap baris atau setiap file.
7. **Demo:** praktikkan satu skenario warga dan admin dari awal sampai selesai.
8. **Pengujian dan penutup:** sampaikan hasil pengujian yang benar-benar dilakukan, keterbatasan, serta ide pengembangan.

### Cara menerangkan alur kode

Gunakan pola **tujuan → masukan → proses → hasil**. Contoh alur pengiriman pengaduan:

1. Rute `POST /pengaduan` di `routes/web.php` meneruskan permintaan ke `ComplaintController`.
2. `app/Http/Controllers/ComplaintController.php` memvalidasi kategori, judul, lokasi, uraian, serta format dan ukuran foto.
3. Jika ada foto, controller menyimpannya pada disk `public`, lalu membuat pengaduan melalui relasi milik warga yang sedang login.
4. `app/Models/Complaint.php` membuat nomor tiket secara otomatis saat pengaduan baru dibuat.
5. Warga melihat hasilnya pada halaman detail dan dapat melacak tiket melalui halaman publik.
6. Admin membuka detail pengaduan, mengubah status, dan menambahkan tanggapan. Rute admin dilindungi middleware `admin`.

### Berkas penting untuk ditunjukkan

- `routes/web.php`: daftar URL dan controller yang menangani permintaan.
- `app/Http/Controllers/ComplaintController.php`: proses warga melihat, membuat, dan membuka pengaduan miliknya.
- `app/Http/Controllers/Admin/ComplaintController.php`: proses admin meninjau dan menindaklanjuti pengaduan.
- `app/Http/Controllers/HomeController.php`: beranda dan pencarian pengaduan berdasarkan nomor tiket.
- `app/Http/Middleware/AdminMiddleware.php`: pemeriksaan hak akses admin.
- `app/Models/Complaint.php`, `Category.php`, dan `ComplaintResponse.php`: data dan relasi antar model.
- `database/migrations/`: struktur tabel dan kolom basis data.
- `resources/views/`: tampilan Blade, termasuk formulir pengaduan dan halaman lacak.

Jelaskan fungsi bagian yang dipilih, data yang diterima, validasi atau pemeriksaan yang dilakukan, dan hasilnya bagi pengguna. Tidak perlu membacakan kode baris demi baris.

### Skenario demo yang disarankan

1. Tampilkan beranda dan formulir lacak.
2. Masuk sebagai warga, lalu buat pengaduan dengan kategori, lokasi, uraian, dan foto jika diperlukan.
3. Tunjukkan nomor tiket yang terbentuk.
4. Cari pengaduan dengan nomor tiket tersebut.
5. Masuk sebagai admin, ubah status dan tambahkan tanggapan.
6. Lacak kembali tiket untuk memperlihatkan status dan tanggapan terbaru.

Sebelum presentasi, siapkan akun demo dan data yang aman untuk ditampilkan. Jangan tampilkan isi `.env`, kata sandi, atau data pribadi. Pastikan server, basis data, dan penyimpanan foto siap digunakan. Sampaikan keterbatasan dan hasil pengujian secara jujur; jangan mengklaim fitur atau pengujian yang belum dilakukan.

## Ide Pengembangan Lanjutan

- Notifikasi email saat status berubah
- Export laporan ke PDF/Excel
- Peta lokasi (Leaflet)
- Verifikasi email
