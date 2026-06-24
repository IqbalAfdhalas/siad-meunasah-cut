# Instrumen User Testing — SIAD Meunasah Cut

Dokumen ini untuk **menjalankan user testing** (Metrik M6 PRD: skor kemudahan pakai ≥ 80% responden menilai "mudah/sangat mudah"). Responden: **warga** dan **aparatur desa (admin)**.

> Catatan: pengujian otomatis (unit/integrasi, Metrik M5) sudah tercakup oleh suite `php artisan test` (130 test lulus). Dokumen ini melengkapi dengan **pengujian oleh pengguna nyata**.

---

## 1. Persiapan
- Aplikasi berjalan (lokal `http://127.0.0.1:8000` atau hosting demo).
- Sediakan 1 akun admin (default `admin`/`admin12345`) dan minta tiap warga registrasi mandiri.
- Target responden: **≥ 5 warga + 1–2 aparatur desa**.
- Fasilitator mencatat: berhasil/gagal tiap skenario, waktu penyelesaian, dan kendala.

## 2. Skenario Uji (Warga)
| No | Skenario | Langkah | Hasil Diharapkan |
|---|---|---|---|
| W1 | Registrasi akun | Buka `/register`, isi data, kirim | Masuk dashboard, akun dibuat |
| W2 | Login | Login pakai NIK/email + password | Masuk dashboard warga |
| W3 | Ajukan surat | Ajukan Surat → pilih jenis, isi, unggah berkas, kirim | Status "Menunggu Verifikasi" muncul |
| W4 | Pantau status | Buka Status Pengajuan | Daftar + status terkini terlihat |
| W5 | Perbaiki pengajuan | (setelah admin minta perbaikan) Perbaiki & kirim ulang | Status kembali "Menunggu Verifikasi" |
| W6 | Unduh surat | (setelah disetujui) Unduh Surat → unduh PDF | File PDF terunduh |
| W7 | Lihat informasi | Buka Informasi Desa, baca detail | Informasi terbit tampil |
| W8 | Daftar kegiatan | Pada kegiatan dibuka → Daftar Sekarang | Terdaftar (anti-ganda) |
| W9 | Buat pengaduan | Pengaduan → isi + unggah ≥1 foto, kirim | Status "Dikirim", foto tersimpan |
| W10 | Notifikasi | Buka lonceng/Notifikasi, tandai dibaca | Notifikasi tampil & terbaca |
| W11 | Lupa password | Lupa password → email → tautan reset → password baru | Bisa login dengan password baru |

## 3. Skenario Uji (Admin / Aparatur)
| No | Skenario | Langkah | Hasil Diharapkan |
|---|---|---|---|
| A1 | Login admin | Login username admin | Masuk dashboard admin (ringkasan nyata) |
| A2 | Verifikasi – setujui | Pengajuan Masuk → Verifikasi → Setujui (deadline+nomor) | Status "Disetujui", arsip otomatis dibuat |
| A3 | Verifikasi – perbaikan | Minta Perbaikan + catatan | Status "Perlu Perbaikan", warga dinotifikasi |
| A4 | Generate/unggah PDF | Arsip → Generate / Unggah → Unduh | PDF tersedia & bisa diunduh |
| A5 | Kelola pengaduan | Pengaduan Masuk → lihat foto → ubah status | Status berubah, warga dinotifikasi |
| A6 | Kelola informasi | Buat/Publish informasi + gambar | Tampil di halaman publik |
| A7 | Pendaftaran kegiatan | Aktifkan pendaftaran → lihat pendaftar | Daftar pendaftar tampil |
| A8 | Data pengguna | Tambah/Reset password/Nonaktifkan | Aksi berhasil; tak bisa nonaktif diri sendiri |

## 4. Kuesioner Kemudahan Pakai (skala 1–5)
Skala: **1 = Sangat Sulit, 2 = Sulit, 3 = Cukup, 4 = Mudah, 5 = Sangat Mudah**

| No | Pernyataan | 1 | 2 | 3 | 4 | 5 |
|---|---|:-:|:-:|:-:|:-:|:-:|
| 1 | Tampilan/menu mudah dipahami | ☐ | ☐ | ☐ | ☐ | ☐ |
| 2 | Proses registrasi/login mudah | ☐ | ☐ | ☐ | ☐ | ☐ |
| 3 | Mengajukan surat & mengunggah berkas mudah | ☐ | ☐ | ☐ | ☐ | ☐ |
| 4 | Memantau status pengajuan jelas | ☐ | ☐ | ☐ | ☐ | ☐ |
| 5 | Membuat pengaduan + foto mudah | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6 | Notifikasi membantu mengetahui perubahan status | ☐ | ☐ | ☐ | ☐ | ☐ |
| 7 | (Admin) Verifikasi & kelola arsip/pengaduan mudah | ☐ | ☐ | ☐ | ☐ | ☐ |
| 8 | Secara keseluruhan sistem mudah digunakan | ☐ | ☐ | ☐ | ☐ | ☐ |

**Saran/Kendala:**
_________________________________________________________________

## 5. Rekap & Kriteria Lulus (Metrik M6)
- Hitung persentase responden yang memberi nilai **4–5** ("mudah/sangat mudah") per pernyataan & keseluruhan.
- **Target: ≥ 80%** responden menilai mudah/sangat mudah pada pernyataan keseluruhan (No. 8).

| Pernyataan | % nilai 4–5 | Lulus (≥80%)? |
|---|---|---|
| Keseluruhan (No.8) | ____% | ☐ Ya ☐ Tidak |

Catat temuan perbaikan dari kolom Saran/Kendala untuk iterasi berikutnya.
