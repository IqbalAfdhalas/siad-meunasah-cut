<?php

namespace Tests\Feature\Admin;

use App\Models\InformasiDesa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InformasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function payload(array $o = []): array
    {
        return array_merge([
            'judul' => 'Pengumuman Penting',
            'kategori' => 'pengumuman',
            'tanggal_publikasi' => now()->toDateString(),
            'isi' => 'Isi pengumuman.',
            'action' => 'publish',
        ], $o);
    }

    public function test_admin_can_list_with_status_filter(): void
    {
        $this->actingAsAdmin();
        InformasiDesa::factory()->draf()->create(['judul' => 'Masih Draf']);
        $this->get(route('admin.informasi.index', ['status' => 'draf']))->assertOk()->assertSee('Masih Draf');
    }

    public function test_publish_sets_terbit(): void
    {
        $admin = $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), $this->payload())
            ->assertRedirect(route('admin.informasi.index'))->assertSessionHas('status');
        $this->assertDatabaseHas('informasi_desa', ['judul' => 'Pengumuman Penting', 'status' => 'terbit', 'id_user' => $admin->id_user]);
    }

    public function test_draf_sets_draf(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), $this->payload(['action' => 'draf', 'judul' => 'Draf Dulu']));
        $this->assertDatabaseHas('informasi_desa', ['judul' => 'Draf Dulu', 'status' => 'draf']);
    }

    public function test_create_with_gambar_stores_public(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), $this->payload(['gambar' => UploadedFile::fake()->image('cover.jpg')]));
        $row = InformasiDesa::latest('id_informasi')->first();
        $this->assertNotNull($row->gambar);
        Storage::disk('public')->assertExists($row->gambar);
    }

    public function test_create_validates_required(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), ['action' => 'publish'])
            ->assertSessionHasErrors(['judul', 'kategori', 'tanggal_publikasi', 'isi']);
    }

    public function test_create_rejects_invalid_kategori(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), $this->payload(['kategori' => 'ngawur']))->assertSessionHasErrors('kategori');
    }

    public function test_create_rejects_oversize_gambar(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.informasi.store'), $this->payload(['gambar' => UploadedFile::fake()->image('big.jpg')->size(3000)]))
            ->assertSessionHasErrors('gambar');
    }

    public function test_admin_can_update(): void
    {
        $this->actingAsAdmin();
        $info = InformasiDesa::factory()->create();
        $this->put(route('admin.informasi.update', $info), $this->payload(['judul' => 'Judul Update', 'action' => 'publish', 'pendaftaran_dibuka' => '1']))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('informasi_desa', ['id_informasi' => $info->id_informasi, 'judul' => 'Judul Update']);
    }

    public function test_admin_can_delete(): void
    {
        $this->actingAsAdmin();
        $info = InformasiDesa::factory()->create();
        $this->delete(route('admin.informasi.destroy', $info))->assertSessionHas('status');
        $this->assertDatabaseMissing('informasi_desa', ['id_informasi' => $info->id_informasi]);
    }

    public function test_admin_views_pendaftar(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga(['nama' => 'Pendaftar Satu']);
        $info = InformasiDesa::factory()->kegiatanDibuka()->create();
        $info->pendaftaran()->create(['id_user' => $warga->id_user, 'tanggal_daftar' => now()]);

        $this->get(route('admin.informasi.pendaftar', $info))->assertOk()->assertSee('Pendaftar Satu');
    }
}
