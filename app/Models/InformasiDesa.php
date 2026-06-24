<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InformasiDesa extends Model
{
    use HasFactory;

    protected $table = 'informasi_desa';
    protected $primaryKey = 'id_informasi';

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'kategori',
        'status',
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

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(PendaftaranKegiatan::class, 'id_informasi', 'id_informasi');
    }

    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit');
    }
}
