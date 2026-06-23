<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_desa', function (Blueprint $table) {
            $table->id('id_informasi');
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('gambar', 255)->nullable();
            $table->enum('kategori', ['berita', 'kegiatan', 'pengumuman'])->default('berita');
            $table->dateTime('tanggal_publikasi');
            $table->boolean('pendaftaran_dibuka')->default(false); // [TERBUKA] lihat FR-13
            $table->foreignId('id_user')->nullable()->constrained('user', 'id_user'); // admin penulis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_desa');
    }
};
