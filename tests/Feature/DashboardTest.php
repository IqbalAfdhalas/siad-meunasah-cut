<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * M6: smoke test dashboard (FR-17) — sebelumnya hanya teruji status 200 generik.
 * Pastikan kedua dashboard merender dengan data nyata tanpa error & owner-scoped untuk warga.
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_with_data(): void
    {
        $this->actingAsAdmin();
        PengajuanSurat::factory()->create(['status' => 'menunggu_verifikasi']);
        Pengaduan::factory()->create(['status' => 'dikirim']);

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_masyarakat_dashboard_shows_only_own_data(): void
    {
        $warga = $this->actingAsWarga();
        $milikSaya = JenisSurat::factory()->create(['nama_surat' => 'SuratMilikSaya']);
        $milikOrang = JenisSurat::factory()->create(['nama_surat' => 'SuratOrangLain']);
        PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'id_jenis_surat' => $milikSaya->id_jenis_surat]);
        // Pengajuan milik orang lain tak boleh muncul di dashboard warga ini.
        PengajuanSurat::factory()->create(['id_jenis_surat' => $milikOrang->id_jenis_surat]);

        $this->get(route('dashboard'))->assertOk()->assertSee('SuratMilikSaya')->assertDontSee('SuratOrangLain');
    }
}
