<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranKegiatan extends Model
{
    protected $table = 'pendaftaran_kegiatan';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = ['id_informasi', 'id_user', 'tanggal_daftar'];

    protected function casts(): array
    {
        return ['tanggal_daftar' => 'datetime'];
    }

    public function informasi(): BelongsTo
    {
        return $this->belongsTo(InformasiDesa::class, 'id_informasi', 'id_informasi');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
