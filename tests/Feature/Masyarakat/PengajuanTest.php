<?php

namespace Tests\Feature\Masyarakat;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_warga_can_submit_with_file_and_notifies(): void
    {
        $admin = $this->admin();
        $warga = $this->actingAsWarga();
        $js = JenisSurat::factory()->create();

        $this->post(route('pengajuan.store'), [
            'id_jenis_surat' => $js->id_jenis_surat,
            'keperluan' => 'Beasiswa',
            'keterangan' => null,
            'file_pendukung' => UploadedFile::fake()->create('berkas.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('pengajuan.index'))->assertSessionHas('status');

        $p = PengajuanSurat::where('id_user', $warga->id_user)->first();
        $this->assertNotNull($p);
        $this->assertSame('menunggu_verifikasi', $p->status);
        Storage::disk('local')->assertExists($p->file_pendukung);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $admin->id_user]);
    }

    public function test_store_requires_file(): void
    {
        $this->actingAsWarga();
        $js = JenisSurat::factory()->create();
        $this->post(route('pengajuan.store'), ['id_jenis_surat' => $js->id_jenis_surat, 'keperluan' => 'x'])
            ->assertSessionHasErrors('file_pendukung');
    }

    public function test_store_rejects_invalid_file_type(): void
    {
        $this->actingAsWarga();
        $js = JenisSurat::factory()->create();
        $this->post(route('pengajuan.store'), [
            'id_jenis_surat' => $js->id_jenis_surat, 'keperluan' => 'x',
            'file_pendukung' => UploadedFile::fake()->create('x.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('file_pendukung');
    }

    public function test_store_rejects_oversize_file(): void
    {
        $this->actingAsWarga();
        $js = JenisSurat::factory()->create();
        $this->post(route('pengajuan.store'), [
            'id_jenis_surat' => $js->id_jenis_surat, 'keperluan' => 'x',
            'file_pendukung' => UploadedFile::fake()->create('big.pdf', 6000, 'application/pdf'),
        ])->assertSessionHasErrors('file_pendukung');
    }

    public function test_store_requires_valid_jenis(): void
    {
        $this->actingAsWarga();
        $this->post(route('pengajuan.store'), [
            'id_jenis_surat' => 9999, 'keperluan' => 'x',
            'file_pendukung' => UploadedFile::fake()->create('b.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('id_jenis_surat');
    }

    public function test_warga_sees_only_own(): void
    {
        $warga = $this->actingAsWarga();
        $mine = PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'keperluan' => 'PunyaSaya']);
        $other = PengajuanSurat::factory()->create(['keperluan' => 'PunyaOrang']);

        $this->get(route('pengajuan.index'))->assertOk()->assertSee('PunyaSaya')->assertDontSee('PunyaOrang');
    }

    public function test_edit_only_when_perlu_perbaikan(): void
    {
        $warga = $this->actingAsWarga();
        $p = PengajuanSurat::factory()->perluPerbaikan()->create(['id_user' => $warga->id_user]);
        $this->get(route('pengajuan.edit', $p))->assertOk();
    }

    public function test_edit_forbidden_when_not_perlu_perbaikan(): void
    {
        $warga = $this->actingAsWarga();
        $p = PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'status' => 'menunggu_verifikasi']);
        $this->get(route('pengajuan.edit', $p))->assertForbidden();
    }

    public function test_edit_forbidden_for_others(): void
    {
        $this->actingAsWarga();
        $p = PengajuanSurat::factory()->perluPerbaikan()->create();
        $this->get(route('pengajuan.edit', $p))->assertForbidden();
    }

    public function test_resubmit_sets_menunggu_and_notifies(): void
    {
        $admin = $this->admin();
        $warga = $this->actingAsWarga();
        $js = JenisSurat::factory()->create();
        $p = PengajuanSurat::factory()->perluPerbaikan()->create(['id_user' => $warga->id_user, 'id_jenis_surat' => $js->id_jenis_surat]);

        $this->put(route('pengajuan.update', $p), ['id_jenis_surat' => $js->id_jenis_surat, 'keperluan' => 'Revisi'])
            ->assertRedirect(route('pengajuan.index'));

        $this->assertSame('menunggu_verifikasi', $p->fresh()->status);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $admin->id_user]);
    }

    public function test_berkas_owner_only(): void
    {
        $warga = $this->actingAsWarga();
        Storage::disk('local')->put('pengajuan/file.pdf', 'data');
        $p = PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'file_pendukung' => 'pengajuan/file.pdf']);
        $this->get(route('pengajuan.berkas', $p))->assertOk();
    }

    public function test_berkas_cross_user_403(): void
    {
        $this->actingAsWarga();
        Storage::disk('local')->put('pengajuan/file.pdf', 'data');
        $p = PengajuanSurat::factory()->create(['file_pendukung' => 'pengajuan/file.pdf']);
        $this->get(route('pengajuan.berkas', $p))->assertForbidden();
    }

    public function test_berkas_404_when_missing(): void
    {
        $warga = $this->actingAsWarga();
        $p = PengajuanSurat::factory()->create(['id_user' => $warga->id_user, 'file_pendukung' => 'pengajuan/hilang.pdf']);
        $this->get(route('pengajuan.berkas', $p))->assertNotFound();
    }
}
