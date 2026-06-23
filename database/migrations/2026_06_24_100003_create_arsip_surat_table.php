<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_surat', function (Blueprint $table) {
            $table->id('id_arsip');
            $table->foreignId('id_pengajuan')->nullable()->constrained('pengajuan_surat', 'id_pengajuan_surat'); // NULL bila arsip manual
            $table->string('nomor_surat', 50);
            $table->date('tanggal_surat');
            $table->string('file_surat', 255)->nullable();  // path PDF surat jadi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_surat');
    }
};
