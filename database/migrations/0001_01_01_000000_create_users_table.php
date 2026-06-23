<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel `user` (singular, sesuai ERD PRD §6.2). PK non-standar: id_user.
        Schema::create('user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama', 100);
            $table->string('nik', 16)->unique();          // 16 digit, unik
            $table->string('alamat', 255)->nullable();
            $table->string('email', 100)->unique();        // [ASUMSI A1] untuk registrasi/notifikasi/reset
            $table->string('no_hp', 20);                   // nomor HP (mockup 3.11) — wajib
            $table->string('username', 50)->nullable()->unique(); // diisi admin; warga login via NIK/email
            $table->string('password', 255);               // hash bcrypt (NFR-S1)
            $table->enum('role', ['masyarakat', 'admin'])->default('masyarakat');
            $table->boolean('aktif')->default(true);       // status akun (mockup 3.23) — nonaktif tak bisa login
            $table->timestamp('last_login_at')->nullable(); // "Terakhir Login" (mockup 3.23)
            $table->rememberToken();                       // dukung "remember me" (konvensi Laravel)
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('user');
    }
};
