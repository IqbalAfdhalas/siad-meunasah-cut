<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';
    protected $primaryKey = 'id_jenis_surat';

    protected $fillable = ['nama_surat', 'keterangan'];

    public function pengajuan(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'id_jenis_surat', 'id_jenis_surat');
    }
}
