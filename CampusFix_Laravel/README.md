# CampusFix — Helpdesk IT Kampus (SDG 9)

**Aplikasi Laravel 13 + MySQL**, dibuat untuk proyek kelompok Web Programming, dengan tema **SDG 9 (Industry, Innovation and Infrastructure)**. Solusi berfokus pada pencatatan dan penanganan gangguan infrastruktur IT di kampus.

> Source ZIP sudah berisi project Laravel lengkap **kecuali folder `vendor/` dan `composer.lock`** (dependency dari Composer yang memang tidak didistribusikan). Tidak perlu membuat project Laravel kosong lagi. Berkas `vendor/` dibuat melalui `composer install`. Aplikasi belum di-host.

## Fitur yang tersedia

- Landing page responsif dengan konteks SDG 9.
- Login, register, logout; registrasi umum hanya untuk role **pelapor**.
- Role **pelapor / teknisi / admin**, pembatasan akses di server (middleware dan pemeriksaan objek).
- CRUD tiket: buat, baca, edit selagi `Open`, **soft delete oleh admin**, dan batalkan oleh pelapor selagi `Open`.
- CRUD kategori oleh admin. Kategori yang pernah dipakai **dinonaktifkan**, bukan dihapus permanen.
- Penugasan teknisi oleh admin dan alur `Open → In Progress → Resolved → Closed`.
- Catatan penanganan dan histori status / penugasan.
- Dashboard dengan statistik dan median waktu penyelesaian (Collection).
- Pencarian, filter, pagination, validasi, CSRF, rate limit login.
- Bahasa Indonesia / English (menu ID/EN) via session + middleware.
- Migration, Seeder demo, dan feature tests.

## 1. Persiapan di Windows (VS Code)

Syarat: **PHP 8.3+**, Composer, **MySQL 8 / MariaDB versi kompatibel**, extension PHP `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`, `ctype`, `xml`, dan `tokenizer`. Kamu sebelumnya telah menginstal PHP melalui **Laravel Herd**. Pastikan server MySQL berjalan (contohnya lewat XAMPP atau MySQL Server).

1. Ekstrak ZIP ke folder, misalnya `C:\Users\<user>\Documents\Tugas\CampusFix_Laravel`.
2. Buka folder **CampusFix_Laravel** di VS Code. Pada terminal PowerShell jalankan:

   ```powershell
   php -v
   composer --version
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Buat **database kosong** di MySQL bernama `campusfix`.

   - Lewat phpMyAdmin (mis. `http://localhost/phpmyadmin`) → **New** → database `campusfix`.
   - Atau MySQL CLI: `CREATE DATABASE campusfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

4. Buka `.env` dan sesuaikan informasi MySQL (contoh lokal):

   ```ini
   APP_NAME=CampusFix
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=campusfix
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Jika MySQL memakai password, isikan `DB_PASSWORD` sesuai akun lokal. Jangan kirim `.env` ke siapa pun.

5. Jalankan:

   ```powershell
   php artisan config:clear
   php artisan migrate --seed
   php artisan serve
   ```

6. Buka **http://127.0.0.1:8000**.

Jika port 8000 sudah dipakai, jalankan `php artisan serve --port=8001` lalu buka http://127.0.0.1:8001. Sesuaikan `APP_URL` bila diperlukan.

**Catatan:** CSS aplikasi berada di `public/css/app.css`. Tidak perlu `npm install` atau `npm run dev`. Google Fonts opsional; tanpa internet font fallback sistem tetap ada.

### Akun demo (hanya ketika `APP_ENV=local`)

| Peran | Email | Password demo |
|---|---|---|
| Admin | `admin@campusfix.test` | `Admin12345!` |
| Teknisi | `teknisi@campusfix.test` | `Teknisi12345!` |
| Pelapor | `pelapor@campusfix.test` | `Pelapor12345!` |

> **PENTING:** Ini adalah kredensial sintetis untuk pengujian lokal, **JANGAN** digunakan di hosting publik. Seeder diblokir ketika `APP_ENV=production`. Untuk membuat admin/teknisi pada hosting gunakan perintah aman berikut dari SSH:
>
> `php artisan campusfix:create-user admin@domainmu.com admin --name="Admin IT"`
>
> `php artisan campusfix:create-user teknisi@domainmu.com technician --name="Teknisi"`
>
> CLI akan meminta password secara tersembunyi. Gunakan password yang berbeda untuk tiap akun.

## 2. Alur demo presentasi

1. Login sebagai **Pelapor**, buka **Buat Laporan**, isi judul, lokasi, kategori, prioritas, deskripsi. Submit → muncul detail tiket dan histori `created`.
2. Logout. Login **Admin**. Buka laporan baru → pilih teknisi pada **Tugaskan Teknisi** dan simpan.
3. Logout. Login **Teknisi**. Tiket tersebut muncul di daftar. Ubah `Open` → `In Progress`.
4. Setelah perbaikan, tulis catatan (minimal 5 karakter) dan ubah `In Progress` → `Resolved`.
5. Login **Admin** lagi. Ubah `Resolved` → `Closed`. Lihat riwayat perubahan pada detail.
6. Admin membuka **Kategori** → menambah, mengedit, menonaktifkan kategori. Dashboard menampilkan ringkasan.
7. Tunjukkan pilihan bahasa **ID/EN** dan jelaskan SDG 9: pelaporan membantu pemeliharaan layanan infrastruktur digital.

## 3. Hak akses

| Fitur | Pelapor | Teknisi | Admin |
|---|---|---|---|
| Buat laporan | Ya | Tidak | Tidak |
| Lihat laporan | Miliknya | Yang ditugaskan | Semua |
| Edit laporan Open | Miliknya | Tidak | Ya |
| Batalkan laporan Open | Miliknya | Tidak | Admin via status |
| Assign teknisi | Tidak | Tidak | Ya |
| Update status | Tidak | Yang ditugaskan | Ya |
| Tutup status Closed | Tidak | Tidak | Ya |
| Soft-delete laporan | Tidak | Tidak | Ya |
| CRUD kategori | Tidak | Tidak | Ya |

Admin tidak dapat mengubah status Open menjadi In Progress jika belum ada teknisi yang ditugaskan. Teknisi tidak dapat mengubah status tiket yang bukan tugasnya. Catatan wajib saat Resolve.

## 4. Struktur project

```text
app/
  Http/Controllers/{AuthController,DashboardController,TicketController,TicketWorkflowController,CategoryController}.php
  Http/Middleware/{EnsureRole,SetLocale}.php
  Models/{User,Category,Ticket,TicketUpdate}.php
bootstrap/app.php
config/...
database/{migrations,seeders,factories}/...
lang/{id,en}/ui.php
public/css/app.css
resources/views/{layouts,auth,tickets,categories,errors}/...
routes/{web,console}.php
tests/Feature/CampusFixTest.php
```

Database: `users` (1:N `tickets` sebagai pelapor dan penugasan), `categories` (1:N `tickets`), `tickets` (1:N `ticket_updates`). Soft delete menggunakan `deleted_at`.

## 5. Menjalankan automated tests

Feature tests menggunakan SQLite **hanya untuk pengujian**, supaya MySQL lokal tidak dibersihkan saat tes:

```powershell
php artisan test
```

Membutuhkan extension `pdo_sqlite` untuk environment testing. **Aplikasi utama dan hosting tetap menggunakan MySQL**. Jangan mengeksekusi `php artisan migrate:fresh` terhadap database berisi data penting karena menghapus seluruh tabel.

## 6. Hosting pada tahap akhir

Cari hosting yang mendukung **PHP 8.3+, Composer atau SSH untuk build, MySQL yang persisten, SSL/TLS, dan document root yang diarahkan ke `public/`**. Hosting statis (GitHub Pages/Netlify static) saja tidak cukup. Tahapan umum:

1. Upload source / deploy dari Git (tanpa `.env`, `vendor/`, dump database, dan data privat).
2. Siapkan MySQL dengan user berpassword kuat, tetapkan variabel lingkungan untuk database.
3. Jalankan `composer install --no-dev --optimize-autoloader` pada server/CI.
4. Simpan `.env` production terpisah (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `APP_KEY` yang valid). `php artisan key:generate` sekali saat awal instalasi; jangan ubah key setelah aplikasi berjalan.
5. Jalankan `php artisan migrate --force` untuk membuat tabel **tanpa demo seeder**.
6. Buat akun admin/teknisi dengan `campusfix:create-user` melalui SSH.
7. Pastikan folder `storage/` dan `bootstrap/cache/` writable, `public/` menjadi document root. Jalankan `php artisan config:cache` lalu `php artisan route:cache` bila tidak ada konflik.
8. Uji login, CRUD kategori/tiket, assignment, status, histori, bahasa, dan HTTPS. Buat backup MySQL.

**Jangan pernah** memindahkan `public/index.php` ke root project atau mengizinkan web server mengekspos `.env`. Penyedia hosting dan domain belum dipilih; project ini belum di-deploy.

## 7. Penyelesaian masalah umum

- `Class ... not found`: pastikan `composer install` berhasil, kemudian `composer dump-autoload`.
- `could not find driver`: aktifkan `pdo_mysql` di `php.ini` milik PHP yang sedang digunakan.
- `Access denied for user`: perbaiki `DB_USERNAME`/`DB_PASSWORD` di `.env`, lalu `php artisan config:clear`.
- `Unknown database 'campusfix'`: buat database kosong terlebih dahulu.
- `No application encryption key`: jalankan `php artisan key:generate`.
- `419 Page Expired`: pastikan session tersimpan, `APP_URL` benar, browser mendukung cookie, dan semua POST menyertakan `@csrf`.
- `403 Forbidden`: role belum mempunyai izin; login menggunakan akun yang benar.
- Tampilan tanpa font khusus: CSS memakai Google Fonts secara opsional; koneksi internet dapat diperlukan untuk mengunduh font, bukan untuk logic aplikasi.

## Catatan project

- Sumber terinspirasi materi dosen Sesi 8–13; fitur `Authentication`, `Session & Middleware`, `Collection`, `Localization`, `CRUD`, dan MySQL diimplementasikan.
- SDG 9 adalah keterkaitan konseptual; statistik dashboard adalah indikator internal demo, **bukan** indikator resmi PBB.
- Akun lokal menggunakan data sintetis; tidak ada integrasi nyata dengan sistem kampus.
- Kode disiapkan untuk PHP 8.3+ dan Laravel 13. Aplikasi tidak dapat diuji end-to-end di lingkungan pembuatan berkas karena dependensi `vendor/` serta database server tidak tersedia di sini; jalankan `composer install`, `migrate --seed`, dan tes pada PC kamu untuk verifikasi final.
