<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';

    protected $fillable = ['id_user', 'judul', 'keterangan', 'status', 'tanggal_pengaduan'];

    protected function casts(): array
    {
        return ['tanggal_pengaduan' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranPengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }
}
