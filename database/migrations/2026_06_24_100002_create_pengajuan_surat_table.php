<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id('id_pengajuan_surat');
            $table->foreignId('id_user')->constrained('user', 'id_user');
            $table->foreignId('id_jenis_surat')->constrained('jenis_surat', 'id_jenis_surat');
            $table->string('keperluan', 255);               // tujuan pengajuan (mockup 3.14)
            $table->text('keterangan')->nullable();          // keterangan tambahan (opsional)
            $table->dateTime('tanggal_pengajuan');
            $table->enum('status', ['menunggu_verifikasi', 'disetujui', 'perlu_perbaikan'])->default('menunggu_verifikasi');
            $table->date('deadline')->nullable();          // diisi admin saat menyetujui
            $table->string('file_pendukung', 255)->nullable();
            $table->text('catatan_admin')->nullable();      // alasan perlu_perbaikan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};
