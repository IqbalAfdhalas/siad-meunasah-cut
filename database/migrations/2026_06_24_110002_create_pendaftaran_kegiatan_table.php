<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_kegiatan', function (Blueprint $table) {
            $table->id('id_pendaftaran');
            $table->foreignId('id_informasi')->constrained('informasi_desa', 'id_informasi')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('user', 'id_user');
            $table->dateTime('tanggal_daftar');
            $table->timestamps();
            $table->unique(['id_informasi', 'id_user']); // cegah daftar ganda
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_kegiatan');
    }
};
