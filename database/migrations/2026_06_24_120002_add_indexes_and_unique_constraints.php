<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Integritas & performa (audit LOW-A):
 * - nomor_surat WAJIB unik (cegah nomor surat resmi ganda).
 * - Indeks pada kolom yang sering difilter/diurutkan (status, kategori, tanggal,
 *   serta (id_user, dibaca) untuk hitungan notifikasi belum-dibaca di tiap halaman).
 *   Kolom FK (id_user, id_jenis_surat, id_pengajuan) sudah otomatis ber-indeks via constrained().
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsip_surat', function (Blueprint $table) {
            $table->unique('nomor_surat');
        });

        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('pengaduan', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('informasi_desa', function (Blueprint $table) {
            $table->index(['status', 'kategori', 'tanggal_publikasi'], 'informasi_desa_listing_index');
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->index(['id_user', 'dibaca'], 'notifikasi_user_dibaca_index');
        });
    }

    public function down(): void
    {
        Schema::table('arsip_surat', function (Blueprint $table) {
            $table->dropUnique('arsip_surat_nomor_surat_unique');
        });

        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->dropIndex('pengajuan_surat_status_index');
        });

        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropIndex('pengaduan_status_index');
        });

        Schema::table('informasi_desa', function (Blueprint $table) {
            $table->dropIndex('informasi_desa_listing_index');
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropIndex('notifikasi_user_dibaca_index');
        });
    }
};
