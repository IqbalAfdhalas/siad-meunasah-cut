<?php

namespace Tests\Feature\Admin;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisSuratTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list(): void
    {
        $this->actingAsAdmin();
        $js = JenisSurat::factory()->create();
        $this->get(route('admin.jenis-surat.index'))->assertOk()->assertSee($js->nama_surat);
    }

    public function test_admin_can_create(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.jenis-surat.store'), ['nama_surat' => 'Surat Uji', 'keterangan' => 'ket'])
            ->assertRedirect(route('admin.jenis-surat.index'))->assertSessionHas('status');
        $this->assertDatabaseHas('jenis_surat', ['nama_surat' => 'Surat Uji']);
    }

    public function test_create_requires_nama_surat(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.jenis-surat.store'), ['nama_surat' => ''])->assertSessionHasErrors('nama_surat');
    }

    public function test_admin_can_update(): void
    {
        $this->actingAsAdmin();
        $js = JenisSurat::factory()->create();
        $this->put(route('admin.jenis-surat.update', $js), ['nama_surat' => 'Diubah', 'keterangan' => 'x'])
            ->assertRedirect(route('admin.jenis-surat.index'));
        $this->assertDatabaseHas('jenis_surat', ['id_jenis_surat' => $js->id_jenis_surat, 'nama_surat' => 'Diubah']);
    }

    public function test_admin_can_delete(): void
    {
        $this->actingAsAdmin();
        $js = JenisSurat::factory()->create();
        $this->delete(route('admin.jenis-surat.destroy', $js))->assertRedirect(route('admin.jenis-surat.index'));
        $this->assertDatabaseMissing('jenis_surat', ['id_jenis_surat' => $js->id_jenis_surat]);
    }

    public function test_cannot_delete_jenis_surat_in_use(): void
    {
        // H1: jenis surat yang dipakai pengajuan tak boleh dihapus → pesan ramah, BUKAN error 500.
        $this->actingAsAdmin();
        $js = JenisSurat::factory()->create();
        PengajuanSurat::factory()->create(['id_jenis_surat' => $js->id_jenis_surat]);

        $this->delete(route('admin.jenis-surat.destroy', $js))->assertSessionHas('error');
        $this->assertDatabaseHas('jenis_surat', ['id_jenis_surat' => $js->id_jenis_surat]);
    }

    public function test_warga_forbidden(): void
    {
        $this->actingAsWarga();
        $this->get(route('admin.jenis-surat.index'))->assertForbidden();
    }
}
