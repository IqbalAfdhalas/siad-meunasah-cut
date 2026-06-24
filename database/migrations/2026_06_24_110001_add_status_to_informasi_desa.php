<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informasi_desa', function (Blueprint $table) {
            $table->enum('status', ['draf', 'terbit'])->default('draf')->after('kategori'); // mockup 3.22
        });

        // Tambah kategori 'dokumentasi' (mockup 3.17)
        DB::statement("ALTER TABLE informasi_desa MODIFY COLUMN kategori ENUM('berita','pengumuman','kegiatan','dokumentasi') NOT NULL DEFAULT 'berita'");
    }

    public function down(): void
    {
        Schema::table('informasi_desa', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        // Hindari error saat menyusutkan ENUM: alihkan baris berkategori 'dokumentasi'
        // (nilai yang akan dihapus) ke 'berita' lebih dulu agar MODIFY tidak gagal.
        DB::statement("UPDATE informasi_desa SET kategori = 'berita' WHERE kategori = 'dokumentasi'");
        DB::statement("ALTER TABLE informasi_desa MODIFY COLUMN kategori ENUM('berita','kegiatan','pengumuman') NOT NULL DEFAULT 'berita'");
    }
};
