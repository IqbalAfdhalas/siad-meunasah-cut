<?php

namespace Tests\Feature\Masyarakat;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnduhSuratTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_index_lists_only_own_approved(): void
    {
        $warga = $this->actingAsWarga();
        $jsA = JenisSurat::factory()->create(['nama_surat' => 'Surat Disetujui A']);
        $jsB = JenisSurat::factory()->create(['nama_surat' => 'Surat Menunggu B']);
        PengajuanSurat::factory()->disetujui()->create(['id_user' => $warga->id_user, 'id_jenis_surat' => $jsA->id_jenis_surat]);
        PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'id_jenis_surat' => $jsB->id_jenis_surat, 'status' => 'menunggu_verifikasi']);

        $this->get(route('unduh.index'))->assertOk()->assertSee('Surat Disetujui A')->assertDontSee('Surat Menunggu B');
    }

    public function test_warga_downloads_own_surat(): void
    {
        $warga = $this->actingAsWarga();
        Storage::disk('local')->put('surat/s.pdf', 'x');
        $p = PengajuanSurat::factory()->disetujui()->create(['id_user' => $warga->id_user]);
        $arsip = $p->arsip()->create(['nomor_surat' => 'A/1', 'tanggal_surat' => now(), 'file_surat' => 'surat/s.pdf']);

        $this->get(route('unduh.download', $arsip))->assertOk();
    }

    public function test_cannot_download_others_surat(): void
    {
        $this->actingAsWarga();
        Storage::disk('local')->put('surat/s.pdf', 'x');
        $p = PengajuanSurat::factory()->disetujui()->create(); // milik orang lain
        $arsip = $p->arsip()->create(['nomor_surat' => 'A/2', 'tanggal_surat' => now(), 'file_surat' => 'surat/s.pdf']);

        $this->get(route('unduh.download', $arsip))->assertForbidden();
    }

    public function test_download_404_when_no_file(): void
    {
        $warga = $this->actingAsWarga();
        $p = PengajuanSurat::factory()->disetujui()->create(['id_user' => $warga->id_user]);
        $arsip = $p->arsip()->create(['nomor_surat' => 'A/3', 'tanggal_surat' => now(), 'file_surat' => null]);

        $this->get(route('unduh.download', $arsip))->assertNotFound();
    }
}
