<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformasiDesa extends Model
{
    protected $table = 'informasi_desa';
    protected $primaryKey = 'id_informasi';

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'kategori',
        'tanggal_publikasi',
        'pendaftaran_dibuka',
        'id_user',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'datetime',
            'pendaftaran_dibuka' => 'boolean',
        ];
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
