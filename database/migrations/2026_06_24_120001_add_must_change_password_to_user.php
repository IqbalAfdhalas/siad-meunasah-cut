<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah flag "wajib ganti password" — di-set saat admin mereset password pengguna
     * (PenggunaController::resetPassword) agar pengguna dipaksa mengganti password sementara
     * saat login berikutnya (ditegakkan middleware EnsurePasswordChanged).
     */
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false)->after('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn('must_change_password');
        });
    }
};
