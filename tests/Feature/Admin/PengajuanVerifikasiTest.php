<?php

namespace Tests\Feature\Admin;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_filters_and_orders(): void
    {
        $this->actingAsAdmin();
        PengajuanSurat::factory()->create(['status' => 'menunggu_verifikasi']);
        PengajuanSurat::factory()->disetujui()->create();

        $this->get(route('admin.pengajuan.index'))->assertOk();                        // jalankan FIELD() ordering
        $this->get(route('admin.pengajuan.index', ['status' => 'disetujui']))->assertOk();
    }

    public function test_index_search_by_nik(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga(['nik' => '3201018888888888', 'nama' => 'Pak Cari']);
        PengajuanSurat::factory()->create(['id_user' => $warga->id_user]);

        $this->get(route('admin.pengajuan.index', ['cari' => '3201018888888888']))->assertOk()->assertSee('Pak Cari');
    }

    public function test_admin_can_show(): void
    {
        $this->actingAsAdmin();
        $p = PengajuanSurat::factory()->create(['keperluan' => 'Lihat Saya']);
        $this->get(route('admin.pengajuan.show', $p))->assertOk()->assertSee('Lihat Saya');
    }

    public function test_setujui_creates_arsip_sets_deadline_and_notifies(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga();
        $js = JenisSurat::factory()->create();
        $p = PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'id_jenis_surat' => $js->id_jenis_surat]);

        $this->put(route('admin.pengajuan.setujui', $p), [
            'deadline' => now()->addDay()->toDateString(),
            'nomor_surat' => '001/MC/VI/2026',
        ])->assertRedirect(route('admin.pengajuan.show', $p))->assertSessionHas('status');

        $this->assertSame('disetujui', $p->fresh()->status);
        $this->assertNotNull($p->fresh()->deadline);
        $this->assertDatabaseHas('arsip_surat', ['id_pengajuan' => $p->id_pengajuan_surat, 'nomor_surat' => '001/MC/VI/2026']);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
    }

    public function test_setujui_validates(): void
    {
        $this->actingAsAdmin();
        $p = PengajuanSurat::factory()->create();
        $this->put(route('admin.pengajuan.setujui', $p), ['nomor_surat' => 'X'])->assertSessionHasErrors('deadline');
        $this->put(route('admin.pengajuan.setujui', $p), ['deadline' => now()->subDay()->toDateString(), 'nomor_surat' => 'X'])
            ->assertSessionHasErrors('deadline');
        $this->put(route('admin.pengajuan.setujui', $p), ['deadline' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors('nomor_surat');
    }

    public function test_setujui_is_idempotent_single_arsip(): void
    {
        $this->actingAsAdmin();
        $p = PengajuanSurat::factory()->create();
        $this->put(route('admin.pengajuan.setujui', $p), ['deadline' => now()->addDay()->toDateString(), 'nomor_surat' => 'A']);
        $this->put(route('admin.pengajuan.setujui', $p), ['deadline' => now()->addDay()->toDateString(), 'nomor_surat' => 'B']);
        $this->assertDatabaseCount('arsip_surat', 1);
        $this->assertDatabaseHas('arsip_surat', ['id_pengajuan' => $p->id_pengajuan_surat, 'nomor_surat' => 'B']);
    }

    public function test_perbaikan_sets_status_catatan_and_notifies(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga();
        $p = PengajuanSurat::factory()->create(['id_user' => $warga->id_user]);

        $this->put(route('admin.pengajuan.perbaikan', $p), ['catatan_admin' => 'Perbaiki foto KTP'])
            ->assertRedirect(route('admin.pengajuan.show', $p))->assertSessionHas('status');

        $this->assertSame('perlu_perbaikan', $p->fresh()->status);
        $this->assertSame('Perbaiki foto KTP', $p->fresh()->catatan_admin);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
    }

    public function test_perbaikan_requires_catatan(): void
    {
        $this->actingAsAdmin();
        $p = PengajuanSurat::factory()->create();
        $this->put(route('admin.pengajuan.perbaikan', $p), [])->assertSessionHasErrors('catatan_admin');
    }

    public function test_perbaikan_blocked_after_disetujui(): void
    {
        // M2: pengajuan yang sudah disetujui tak boleh ditarik mundur ke "perlu perbaikan".
        $this->actingAsAdmin();
        $p = PengajuanSurat::factory()->disetujui()->create();
        $this->put(route('admin.pengajuan.perbaikan', $p), ['catatan_admin' => 'tarik mundur'])
            ->assertSessionHas('error');
        $this->assertSame('disetujui', $p->fresh()->status);
    }
}
