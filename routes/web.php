<?php

use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InformasiController as AdminInformasiController;
use App\Http\Controllers\Admin\JenisSuratController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\PendaftaranController;
use App\Http\Controllers\Masyarakat\PengaduanController as MasyarakatPengaduanController;
use App\Http\Controllers\Masyarakat\PengajuanController as MasyarakatPengajuanController;
use App\Http\Controllers\Masyarakat\SuratController as MasyarakatSuratController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilController;
use App\Models\InformasiDesa;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik / Guest
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $pengumuman = InformasiDesa::terbit()->where('kategori', 'pengumuman')
        ->orderByDesc('tanggal_publikasi')->limit(4)->get();
    $kegiatan = InformasiDesa::terbit()->where('kategori', 'kegiatan')
        ->orderByDesc('tanggal_publikasi')->limit(4)->get();

    return view('welcome', compact('pengumuman', 'kegiatan'));
})->name('home');

// Informasi/kegiatan desa — publik (FR-11/12)
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');
Route::get('/informasi/{informasi}', [InformasiController::class, 'show'])->name('informasi.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register'); // FR-01
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login'); // FR-02
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    // Reset password via email (FR-04)
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']) // FR-03
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Rute Bersama (auth, kedua peran)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'pwd'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');   // FR-05
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Notifikasi in-app (FR-16) — kedua peran, owner-scoped
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::put('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::put('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
});

/*
|--------------------------------------------------------------------------
| Rute Masyarakat (auth + role:masyarakat)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'pwd', 'role:masyarakat'])->group(function () {
    Route::get('/dashboard', [MasyarakatDashboardController::class, 'index'])->name('dashboard');

    // Pengajuan surat (FR-06/07/08/09) — `create` sebelum `{pengajuan}`
    Route::get('/pengajuan', [MasyarakatPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [MasyarakatPengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [MasyarakatPengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}/edit', [MasyarakatPengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [MasyarakatPengajuanController::class, 'update'])->name('pengajuan.update');
    Route::get('/pengajuan/{pengajuan}/berkas', [MasyarakatPengajuanController::class, 'berkas'])->name('pengajuan.berkas');

    // Unduh surat jadi (FR-10)
    Route::get('/unduh', [MasyarakatSuratController::class, 'index'])->name('unduh.index');
    Route::get('/unduh/{arsip}/download', [MasyarakatSuratController::class, 'download'])->name('unduh.download');

    // Pendaftaran kegiatan (FR-13)
    Route::post('/kegiatan/{informasi}/daftar', [PendaftaranController::class, 'store'])->name('kegiatan.daftar');

    // Pengaduan (FR-14/15) — `create` sebelum `{pengaduan}`
    Route::get('/pengaduan', [MasyarakatPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [MasyarakatPengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [MasyarakatPengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [MasyarakatPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::get('/pengaduan/{pengaduan}/lampiran/{lampiran}', [MasyarakatPengaduanController::class, 'lampiran'])->name('pengaduan.lampiran');
});

/*
|--------------------------------------------------------------------------
| Rute Admin (auth + role:admin, prefix /admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'pwd', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard'); // FR-17

    // Verifikasi pengajuan (FR-18/19/20/21)
    Route::get('pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::put('pengajuan/{pengajuan}/setujui', [AdminPengajuanController::class, 'setujui'])->name('pengajuan.setujui');
    Route::put('pengajuan/{pengajuan}/perbaikan', [AdminPengajuanController::class, 'perbaikan'])->name('pengajuan.perbaikan');
    Route::get('pengajuan/{pengajuan}/berkas', [AdminPengajuanController::class, 'berkas'])->name('pengajuan.berkas');

    // Pengaduan masuk (FR-25/26)
    Route::get('pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::put('pengaduan/{pengaduan}/status', [AdminPengaduanController::class, 'status'])->name('pengaduan.status');
    Route::get('pengaduan/{pengaduan}/lampiran/{lampiran}', [AdminPengaduanController::class, 'lampiran'])->name('pengaduan.lampiran');

    // Arsip surat + generate/upload/download PDF (FR-23/22)
    Route::resource('arsip', ArsipController::class)->except('show');
    Route::put('arsip/{arsip}/generate', [ArsipController::class, 'generate'])->name('arsip.generate');
    Route::post('arsip/{arsip}/upload', [ArsipController::class, 'upload'])->name('arsip.upload');
    Route::get('arsip/{arsip}/download', [ArsipController::class, 'download'])->name('arsip.download');

    Route::resource('jenis-surat', JenisSuratController::class)->except('show'); // FR-24

    // Informasi/kegiatan desa (FR-27) + pendaftar (FR-13)
    Route::resource('informasi', AdminInformasiController::class)->except('show');
    Route::get('informasi/{informasi}/pendaftar', [AdminInformasiController::class, 'pendaftar'])->name('informasi.pendaftar');

    Route::resource('pengguna', PenggunaController::class)->except('show');       // FR-28
    Route::put('pengguna/{pengguna}/reset-password', [PenggunaController::class, 'resetPassword'])->name('pengguna.reset');
    Route::put('pengguna/{pengguna}/toggle-aktif', [PenggunaController::class, 'toggleAktif'])->name('pengguna.toggle');
});
