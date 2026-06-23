# SIAD Meunasah Cut

**Sistem Informasi Arsip dan Dokumen Administrasi Desa Meunasah Cut** — aplikasi web untuk pelayanan administrasi desa secara online: pengajuan & arsip surat, informasi/kegiatan desa, dan pengaduan masyarakat.

Dibangun dengan **Laravel 11 (PHP 8.2+)** + **MySQL/MariaDB**, pola MVC, dijalankan via **Apache (XAMPP)**.

Proyek Akhir D-III Manajemen Informatika — Universitas Syiah Kuala, Banda Aceh.

## Peran Pengguna
- **Masyarakat (warga)** — ajukan surat, pantau status, unduh surat, lihat informasi desa, kirim pengaduan.
- **Admin Desa (Sekretaris Desa)** — verifikasi pengajuan, kelola arsip, pengaduan, informasi desa, dan data pengguna.

## Status
🚧 Dalam pengembangan (lihat tahapan pembangunan pada dokumen perencanaan proyek).

## Cara Menjalankan
```bash
composer install
cp .env.example .env            # sesuaikan DB_PORT (XAMPP umumnya 3306, bisa 3307)
php artisan key:generate
php artisan migrate --seed       # membuat tabel + akun admin default
npm install && npm run build     # aset Tailwind/Vite
php artisan serve
```

**Akun admin default (seeder):** username `admin` · password `admin12345` — _ganti setelah demo._
Registrasi mandiri tersedia di `/register` untuk akun masyarakat (warga).
