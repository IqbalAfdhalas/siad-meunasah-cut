<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipSurat extends Model
{
    protected $table = 'arsip_surat';
    protected $primaryKey = 'id_arsip';

    protected $fillable = ['id_pengajuan', 'nomor_surat', 'tanggal_surat', 'file_surat'];

    protected function casts(): array
    {
        return ['tanggal_surat' => 'date'];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanSurat::class, 'id_pengajuan', 'id_pengajuan_surat');
    }
}
