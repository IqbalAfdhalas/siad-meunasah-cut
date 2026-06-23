<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

/**
 * Jenis surat awal (PRD §11.3 — contoh; ganti bila desa punya daftar resmi).
 */
class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_surat' => 'Surat Keterangan Domisili', 'keterangan' => 'Keterangan tempat tinggal/domisili warga. Lampirkan KTP & KK.'],
            ['nama_surat' => 'Surat Pengantar', 'keterangan' => 'Pengantar dari desa untuk keperluan administrasi lanjutan. Lampirkan KTP.'],
            ['nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)', 'keterangan' => 'Untuk keperluan beasiswa/bantuan sosial. Lampirkan KTP & KK.'],
            ['nama_surat' => 'Surat Keterangan Usaha', 'keterangan' => 'Keterangan kepemilikan usaha. Lampirkan KTP & KK.'],
            ['nama_surat' => 'Surat Keterangan Kelahiran', 'keterangan' => 'Keterangan kelahiran. Lampirkan KK & surat dari bidan/RS.'],
            ['nama_surat' => 'Surat Keterangan Kematian', 'keterangan' => 'Keterangan kematian. Lampirkan KK & surat dari RS bila ada.'],
            ['nama_surat' => 'Surat Keterangan Belum Menikah', 'keterangan' => 'Keterangan status belum menikah. Lampirkan KTP & KK.'],
        ];

        foreach ($data as $d) {
            JenisSurat::firstOrCreate(['nama_surat' => $d['nama_surat']], $d);
        }
    }
}
