<?php

namespace Tests\Feature\Admin;

use App\Models\ArsipSurat;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function arsipDariPengajuan(array $arsipAttrs = []): ArsipSurat
    {
        $p = PengajuanSurat::factory()->disetujui()->create();

        return $p->arsip()->create(array_merge([
            'nomor_surat' => '010/MC/VI/2026',
            'tanggal_surat' => now(),
        ], $arsipAttrs));
    }

    public function test_admin_can_list_with_search(): void
    {
        $this->actingAsAdmin();
        $this->arsipDariPengajuan(['nomor_surat' => 'CARI/123']);
        $this->get(route('admin.arsip.index', ['cari' => 'CARI/123']))->assertOk()->assertSee('CARI/123');
    }

    public function test_admin_can_create_manual_arsip(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.arsip.store'), ['nomor_surat' => 'MAN/1', 'tanggal_surat' => now()->toDateString()])
            ->assertRedirect(route('admin.arsip.index'))->assertSessionHas('status');
        $this->assertDatabaseHas('arsip_surat', ['nomor_surat' => 'MAN/1', 'id_pengajuan' => null]);
    }

    public function test_store_validates(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.arsip.store'), [])->assertSessionHasErrors(['nomor_surat', 'tanggal_surat']);
    }

    public function test_admin_can_update(): void
    {
        $this->actingAsAdmin();
        $a = $this->arsipDariPengajuan();
        $this->put(route('admin.arsip.update', $a), ['nomor_surat' => 'UP/9', 'tanggal_surat' => now()->toDateString()])
            ->assertSessionHas('status');
        $this->assertDatabaseHas('arsip_surat', ['id_arsip' => $a->id_arsip, 'nomor_surat' => 'UP/9']);
    }

    public function test_admin_can_delete_with_file(): void
    {
        $this->actingAsAdmin();
        Storage::disk('local')->put('surat/f.pdf', 'x');
        $a = $this->arsipDariPengajuan(['file_surat' => 'surat/f.pdf']);
        $this->delete(route('admin.arsip.destroy', $a))->assertSessionHas('status');
        Storage::disk('local')->assertMissing('surat/f.pdf');
        $this->assertDatabaseMissing('arsip_surat', ['id_arsip' => $a->id_arsip]);
    }

    public function test_generate_pdf_sets_file_surat(): void
    {
        $this->actingAsAdmin();
        $a = $this->arsipDariPengajuan();
        $this->put(route('admin.arsip.generate', $a))->assertSessionHas('status');
        $fresh = $a->fresh();
        $this->assertNotNull($fresh->file_surat);
        Storage::disk('local')->assertExists($fresh->file_surat);
    }

    public function test_generate_manual_arsip_errors(): void
    {
        $this->actingAsAdmin();
        $a = ArsipSurat::create(['nomor_surat' => 'M/1', 'tanggal_surat' => now()]); // tanpa pengajuan
        $this->put(route('admin.arsip.generate', $a))->assertSessionHas('error');
        $this->assertNull($a->fresh()->file_surat);
    }

    public function test_upload_final_pdf(): void
    {
        $this->actingAsAdmin();
        $a = $this->arsipDariPengajuan();
        $this->post(route('admin.arsip.upload', $a), ['file_surat' => UploadedFile::fake()->create('final.pdf', 200, 'application/pdf')])
            ->assertSessionHas('status');
        Storage::disk('local')->assertExists($a->fresh()->file_surat);
    }

    public function test_upload_rejects_non_pdf(): void
    {
        $this->actingAsAdmin();
        $a = $this->arsipDariPengajuan();
        $this->post(route('admin.arsip.upload', $a), ['file_surat' => UploadedFile::fake()->image('x.jpg')])
            ->assertSessionHasErrors('file_surat');
    }

    public function test_admin_download(): void
    {
        $this->actingAsAdmin();
        Storage::disk('local')->put('surat/dl.pdf', 'x');
        $a = $this->arsipDariPengajuan(['file_surat' => 'surat/dl.pdf']);
        $this->get(route('admin.arsip.download', $a))->assertOk();
    }
}
