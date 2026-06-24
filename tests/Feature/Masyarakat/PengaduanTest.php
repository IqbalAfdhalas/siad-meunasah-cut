<?php

namespace Tests\Feature\Masyarakat;

use App\Models\Pengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_warga_can_submit_with_one_photo_and_notifies(): void
    {
        $admin = $this->admin();
        $warga = $this->actingAsWarga();

        $this->post(route('pengaduan.store'), [
            'judul' => 'Selokan mampet',
            'keterangan' => 'Air tergenang dan bau.',
            'file_foto' => [UploadedFile::fake()->image('a.jpg')],
        ])->assertRedirect(route('pengaduan.index'))->assertSessionHas('status');

        $p = Pengaduan::where('id_user', $warga->id_user)->first();
        $this->assertNotNull($p);
        $this->assertSame('dikirim', $p->status);
        $this->assertDatabaseCount('lampiran_pengaduan', 1);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $admin->id_user]);
    }

    public function test_requires_at_least_one_photo(): void
    {
        $this->actingAsWarga();
        $this->post(route('pengaduan.store'), ['judul' => 'x', 'keterangan' => 'y'])
            ->assertSessionHasErrors('file_foto');
    }

    public function test_rejects_more_than_five_photos(): void
    {
        $this->actingAsWarga();
        $fotos = array_map(fn () => UploadedFile::fake()->image('p.jpg'), range(1, 6));
        $this->post(route('pengaduan.store'), ['judul' => 'x', 'keterangan' => 'y', 'file_foto' => $fotos])
            ->assertSessionHasErrors('file_foto');
    }

    public function test_rejects_non_image(): void
    {
        $this->actingAsWarga();
        $this->post(route('pengaduan.store'), [
            'judul' => 'x', 'keterangan' => 'y',
            'file_foto' => [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('file_foto.0');
    }

    public function test_rejects_oversize_photo(): void
    {
        $this->actingAsWarga();
        $this->post(route('pengaduan.store'), [
            'judul' => 'x', 'keterangan' => 'y',
            'file_foto' => [UploadedFile::fake()->image('big.jpg')->size(3000)],
        ])->assertSessionHasErrors('file_foto.0');
    }

    public function test_requires_judul_and_keterangan(): void
    {
        $this->actingAsWarga();
        $this->post(route('pengaduan.store'), ['file_foto' => [UploadedFile::fake()->image('a.jpg')]])
            ->assertSessionHasErrors(['judul', 'keterangan']);
    }

    public function test_warga_sees_only_own(): void
    {
        $warga = $this->actingAsWarga();
        Pengaduan::factory()->create(['id_user' => $warga->id_user, 'judul' => 'PengaduanSaya']);
        Pengaduan::factory()->create(['judul' => 'PengaduanOrang']);

        $this->get(route('pengaduan.index'))->assertOk()->assertSee('PengaduanSaya')->assertDontSee('PengaduanOrang');
    }

    public function test_warga_views_own_detail(): void
    {
        $warga = $this->actingAsWarga();
        $p = Pengaduan::factory()->create(['id_user' => $warga->id_user]);
        $this->get(route('pengaduan.show', $p))->assertOk();
    }

    public function test_cannot_view_others_detail(): void
    {
        $this->actingAsWarga();
        $p = Pengaduan::factory()->create();
        $this->get(route('pengaduan.show', $p))->assertForbidden();
    }

    public function test_lampiran_owner_inline(): void
    {
        $warga = $this->actingAsWarga();
        Storage::disk('local')->put('pengaduan/f.jpg', 'x');
        $p = Pengaduan::factory()->create(['id_user' => $warga->id_user]);
        $l = $p->lampiran()->create(['file_foto' => 'pengaduan/f.jpg', 'tipe_file' => 'image/jpeg']);

        $this->get(route('pengaduan.lampiran', [$p, $l]))->assertOk();
    }

    public function test_lampiran_cross_user_403(): void
    {
        $this->actingAsWarga();
        Storage::disk('local')->put('pengaduan/f.jpg', 'x');
        $p = Pengaduan::factory()->create();
        $l = $p->lampiran()->create(['file_foto' => 'pengaduan/f.jpg', 'tipe_file' => 'image/jpeg']);

        $this->get(route('pengaduan.lampiran', [$p, $l]))->assertForbidden();
    }

    public function test_lampiran_mismatch_404(): void
    {
        $warga = $this->actingAsWarga();
        Storage::disk('local')->put('pengaduan/f.jpg', 'x');
        $p1 = Pengaduan::factory()->create(['id_user' => $warga->id_user]);
        $p2 = Pengaduan::factory()->create(['id_user' => $warga->id_user]);
        $l2 = $p2->lampiran()->create(['file_foto' => 'pengaduan/f.jpg', 'tipe_file' => 'image/jpeg']);

        // lampiran milik p2 diakses lewat p1 -> 404
        $this->get(route('pengaduan.lampiran', [$p1, $l2]))->assertNotFound();
    }

    public function test_lampiran_missing_file_404(): void
    {
        $warga = $this->actingAsWarga();
        $p = Pengaduan::factory()->create(['id_user' => $warga->id_user]);
        $l = $p->lampiran()->create(['file_foto' => 'pengaduan/hilang.jpg', 'tipe_file' => 'image/jpeg']);

        $this->get(route('pengaduan.lampiran', [$p, $l]))->assertNotFound();
    }
}
