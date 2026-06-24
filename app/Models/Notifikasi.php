<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';

    protected $fillable = ['id_user', 'pesan', 'tanggal', 'dibaca'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'dibaca' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Buat notifikasi in-app untuk satu pengguna (FR-29).
     */
    public static function kirim(int $idUser, string $pesan): void
    {
        self::create([
            'id_user' => $idUser,
            'pesan' => $pesan,
            'tanggal' => now(),
            'dibaca' => false,
        ]);
    }

    /**
     * Kirim notifikasi ke seluruh akun admin (D17 — pengajuan/pengaduan baru).
     */
    public static function kirimKeAdmin(string $pesan): void
    {
        User::where('role', 'admin')->pluck('id_user')
            ->each(fn ($id) => self::kirim((int) $id, $pesan));
    }
}
