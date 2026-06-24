<?php

namespace Tests\Feature\Masyarakat;

use App\Models\InformasiDesa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendaftaranKegiatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_register_open_kegiatan(): void
    {
        $warga = $this->actingAsWarga();
        $info = InformasiDesa::factory()->kegiatanDibuka()->create();

        $this->post(route('kegiatan.daftar', $info))
            ->assertRedirect(route('informasi.show', $info))->assertSessionHas('status');
        $this->assertDatabaseHas('pendaftaran_kegiatan', ['id_informasi' => $info->id_informasi, 'id_user' => $warga->id_user]);
    }

    public function test_double_registration_idempotent(): void
    {
        $warga = $this->actingAsWarga();
        $info = InformasiDesa::factory()->kegiatanDibuka()->create();

        $this->post(route('kegiatan.daftar', $info));
        $this->post(route('kegiatan.daftar', $info));
        $this->assertDatabaseCount('pendaftaran_kegiatan', 1);
    }

    public function test_cannot_register_when_closed(): void
    {
        $this->actingAsWarga();
        $info = InformasiDesa::factory()->create(['kategori' => 'kegiatan', 'pendaftaran_dibuka' => false]);
        $this->post(route('kegiatan.daftar', $info))->assertForbidden();
    }

    public function test_cannot_register_non_kegiatan(): void
    {
        $this->actingAsWarga();
        $info = InformasiDesa::factory()->create(['kategori' => 'pengumuman', 'pendaftaran_dibuka' => true]);
        $this->post(route('kegiatan.daftar', $info))->assertForbidden();
    }

    public function test_guest_redirected_to_login(): void
    {
        $info = InformasiDesa::factory()->kegiatanDibuka()->create();
        $this->post(route('kegiatan.daftar', $info))->assertRedirect(route('login'));
    }
}
