<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranPengaduan extends Model
{
    protected $table = 'lampiran_pengaduan';
    protected $primaryKey = 'id_lampiran';

    protected $fillable = ['id_pengaduan', 'file_foto', 'tipe_file'];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }
}
