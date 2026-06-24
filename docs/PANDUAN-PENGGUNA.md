# Panduan Pengguna — SIAD Meunasah Cut

Panduan singkat pemakaian sistem untuk **Warga** dan **Admin Desa (Sekretaris Desa)**.

URL aplikasi (lokal): `http://127.0.0.1:8000`

---

## A. Warga (Masyarakat)

### 1. Registrasi & Login
1. Buka halaman utama → **Daftar Sekarang** (atau `/register`).
2. Isi: Nama, NIK (16 digit), Alamat, Email, No. HP, Password → **Daftar**. Otomatis masuk ke Dashboard.
3. Login berikutnya via **NIK atau Email** + password (`/login`).
4. Lupa password → **Lupa password?** di halaman login → masukkan email → buka tautan reset yang dikirim → buat password baru. (Bila email belum dikonfigurasi, minta admin mereset via Data Pengguna.)

### 2. Ajukan Surat
1. Menu **Ajukan Surat** → pilih Jenis Surat, isi Keperluan/keterangan, **unggah berkas pendukung** (PDF/JPG/PNG ≤ 5 MB) → **Kirim**.
2. Status awal: **Menunggu Verifikasi**.

### 3. Pantau Status & Perbaikan
1. Menu **Status Pengajuan** → lihat daftar + detail (status, deadline, catatan admin).
2. Jika **Perlu Perbaikan** → **Perbaiki & Kirim Ulang** (boleh ganti berkas) → status kembali Menunggu Verifikasi.

### 4. Unduh Surat
- Menu **Unduh Surat** → untuk pengajuan berstatus **Disetujui**, klik **Unduh** (PDF).

### 5. Informasi & Kegiatan Desa
- Menu **Informasi Desa** → baca berita/pengumuman/kegiatan. Pada kegiatan dengan pendaftaran dibuka → **Daftar Sekarang**.

### 6. Pengaduan
1. Menu **Pengaduan** → **Buat Pengaduan** → isi Judul + Keterangan + **minimal 1 foto** (JPG/PNG ≤ 2 MB, maks 5) → **Kirim**.
2. Pantau status (Dikirim → Diproses → Selesai) di daftar/detail pengaduan.

### 7. Notifikasi
- Ikon **lonceng** (kanan atas) / menu **Notifikasi** → pemberitahuan saat status berubah. Klik **Tandai dibaca** / **Tandai semua dibaca**.

---

## B. Admin Desa (Sekretaris Desa)

Login dengan akun admin (default: username `admin` / `admin12345`).

### 1. Verifikasi Pengajuan
1. Menu **Pengajuan Masuk** → cari/filter status → **Verifikasi**.
2. Periksa berkas, lalu:
   - **Setujui**: isi Deadline + Nomor Surat → arsip surat otomatis dibuat, warga dinotifikasi.
   - **Minta Perbaikan**: tulis catatan → warga dinotifikasi untuk memperbaiki.

### 2. Arsip Surat & Generate PDF
- Menu **Arsip Surat** → CRUD + cari (nomor/nama/NIK/jenis) + filter tahun.
- Pada arsip dari pengajuan: **Generate** PDF dari template, atau **Unggah** file final bertanda tangan. **Unduh** untuk mengecek.

### 3. Kelola Pengaduan
- Menu **Pengaduan Masuk** → lihat detail + foto bukti → **Ubah Status** (Diproses/Selesai). Warga dinotifikasi.

### 4. Kelola Informasi Desa
- Menu **Informasi Desa** → buat/edit (judul, kategori, isi, gambar). **Publish** (terbit, tampil publik) atau **Simpan Draf**. Untuk kegiatan, aktifkan **pendaftaran dibuka** lalu lihat **daftar pendaftar**.

### 5. Data Pengguna
- Menu **Data Pengguna** → CRUD akun (warga/admin), **Reset Password** (ke `password123`), **Aktifkan/Nonaktifkan** akun. Tidak dapat menonaktifkan/menghapus akun sendiri.

---

## Catatan
- Akun **nonaktif** tidak dapat login.
- Berkas pengajuan & foto pengaduan disimpan privat; hanya pemilik & admin yang dapat mengaksesnya melalui aplikasi.
- Sistem responsif: pada layar HP, menu dibuka lewat tombol **☰** di kiri atas.
