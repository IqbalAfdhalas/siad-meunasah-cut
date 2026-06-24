# SIAD Meunasah Cut

**Sistem Informasi Arsip dan Dokumen Administrasi Desa Meunasah Cut** — aplikasi web pelayanan administrasi desa secara online: pengajuan & arsip surat, generate PDF, informasi/kegiatan desa, pengaduan masyarakat, dan notifikasi status.

Dibangun dengan **Laravel 11 (PHP 8.2+)** + **MySQL/MariaDB**, pola **MVC**, Tailwind CSS, dijalankan via **XAMPP**.

Proyek Akhir D-III Manajemen Informatika — Universitas Syiah Kuala, Banda Aceh.

---

## Fitur

### Masyarakat (warga)
- Registrasi & login (via NIK/email), kelola profil, reset password.
- **Ajukan surat** + unggah berkas pendukung; **pantau status** (menunggu/disetujui/perlu perbaikan) + deadline; perbaiki & kirim ulang.
- **Unduh surat** jadi (PDF) yang sudah disetujui.
- Lihat **informasi & kegiatan desa**; **daftar kegiatan** bila pendaftaran dibuka.
- **Pengaduan** + foto bukti, pantau tindak lanjut.
- **Notifikasi** in-app saat status berubah.

### Admin Desa (Sekretaris Desa)
- **Verifikasi pengajuan**: setujui (tentukan deadline + nomor surat → arsip otomatis) atau minta perbaikan + catatan.
- **Arsip surat**: CRUD + cari, **generate PDF** dari template atau **unggah** file final.
- **Kelola pengaduan** (lihat + ubah status), **informasi desa** (CRUD + draf/terbit + gambar + pendaftaran kegiatan), **data pengguna** (CRUD + reset password + aktif/nonaktif).
- Notifikasi pengajuan/pengaduan baru.

---

## Persyaratan
- PHP **8.2+**, Composer
- **XAMPP** (MySQL/MariaDB) — pada mesin pengembangan ini MariaDB berjalan di **port 3307** (umumnya 3306)
- Node.js + npm (build aset Tailwind/Vite)

## Instalasi (XAMPP)
```bash
# 1. Dependensi PHP
composer install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate
#   sesuaikan .env: DB_DATABASE=siad_meunasah_cut, DB_PORT=3307 (atau 3306), DB_USERNAME=root, DB_PASSWORD=

# 3. Buat database `siad_meunasah_cut` di phpMyAdmin, lalu migrasi + seed
php artisan migrate --seed        # membuat tabel + akun admin default + jenis surat awal

# 4. Symlink storage (untuk gambar informasi desa)
php artisan storage:link

# 5. Build aset frontend
npm install && npm run build

# 6. Jalankan
php artisan serve                 # http://127.0.0.1:8000
```

## Akun Default (seeder)
| Peran | Login | Password |
|---|---|---|
| Admin (Sekretaris Desa) | username `admin` | nilai `ADMIN_PASSWORD` di `.env` (default lokal `admin12345`) |

> Password admin awal diambil dari variabel `ADMIN_PASSWORD` di `.env` (default lokal `admin12345`). **Ganti dengan password kuat sebelum demo publik / deployment.** Registrasi mandiri warga tersedia di `/register`. Saat admin mereset password pengguna, sistem membuat **password sementara acak** dan memaksa pengguna menggantinya saat login berikutnya.

---

## Pengujian (Automated Test)
Test memakai **database terpisah** `siad_meunasah_cut_test` (dikonfigurasi di `phpunit.xml`) agar data dev aman.
```bash
# 1. Buat database test (sekali) di phpMyAdmin atau:
#    CREATE DATABASE siad_meunasah_cut_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 2. Jalankan seluruh test
php artisan test
```
Suite mencakup unit + feature test seluruh modul (auth/role, pengajuan & verifikasi, arsip+PDF, informasi+pendaftaran, pengaduan, notifikasi, reset password) — **130 test**.

---

## Dokumentasi
- [docs/PANDUAN-PENGGUNA.md](docs/PANDUAN-PENGGUNA.md) — panduan pemakaian (warga & admin).
- [docs/UJI-PENGGUNA.md](docs/UJI-PENGGUNA.md) — skenario uji & kuesioner user testing.

---

## Keamanan & Checklist Sebelum Deploy (Produksi)

Konfigurasi default repo ini ditujukan untuk **demo lokal di XAMPP** (aman di `localhost`). Sebelum aplikasi diakses dari jaringan/internet nyata, lakukan **semua** langkah berikut di `.env` server:

- [ ] `APP_ENV=production` dan **`APP_DEBUG=false`** — mematikan halaman stack-trace yang membocorkan kode & variabel lingkungan.
- [ ] `LOG_LEVEL=warning` (atau `error`).
- [ ] **`ADMIN_PASSWORD`** diisi password kuat (lalu `php artisan db:seed`), atau ganti password admin via menu profil setelah login.
- [ ] **Akun DB non-root** dengan **password kuat** (`DB_USERNAME`/`DB_PASSWORD`) — jangan pakai `root` tanpa password.
- [ ] **`SESSION_SECURE_COOKIE=true`** (wajib di belakang HTTPS) agar cookie sesi tidak terkirim via HTTP polos.
- [ ] **`MAIL_MAILER`** diarahkan ke SMTP nyata (bukan `log`), supaya tautan reset password tidak tertulis di `storage/logs/laravel.log`.
- [ ] Pastikan `storage/logs/` tidak dapat diakses publik (di luar `public/`).
- [ ] Jalankan optimasi: `php artisan config:cache route:cache view:cache` (konfigurasi sudah aman untuk di-cache).

> **Catatan dependensi:** `composer audit` dapat melaporkan advisory pada `laravel/framework 11.x` (CRLF pada rule `email`, Signed-URL). Keduanya **tidak ter-exploit** di aplikasi ini — validasi email memakai egulias `RFCValidation` yang menolak CR/LF, tidak ada penulisan email ke header mail mentah, dan reset password memakai **token database** (bukan signed URL). Perbaikan resmi ada di Laravel 12; pertimbangkan upgrade saat memutakhirkan mayor framework.

## Lisensi
Proyek akademik. Hak cipta pada penulis & Desa Meunasah Cut.
