<?php

namespace Tests\Feature\Admin;

use App\Models\Pengaduan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_filters_and_orders(): void
    {
        $this->actingAsAdmin();
        Pengaduan::factory()->create(['status' => 'dikirim']);
        Pengaduan::factory()->selesai()->create();

        $this->get(route('admin.pengaduan.index'))->assertOk();                       // jalankan FIELD() ordering
        $this->get(route('admin.pengaduan.index', ['status' => 'dikirim']))->assertOk();
    }

    public function test_index_search(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga(['nik' => '3201017777777777']);
        Pengaduan::factory()->create(['id_user' => $warga->id_user, 'judul' => 'CariJudul']);

        $this->get(route('admin.pengaduan.index', ['cari' => 'CariJudul']))->assertOk()->assertSee('CariJudul');
    }

    public function test_admin_can_show(): void
    {
        $this->actingAsAdmin();
        $p = Pengaduan::factory()->create(['judul' => 'LihatPengaduan']);
        $this->get(route('admin.pengaduan.show', $p))->assertOk()->assertSee('LihatPengaduan');
    }

    public function test_change_status_diproses_notifies(): void
    {
        $this->actingAsAdmin();
        $warga = $this->warga();
        $p = Pengaduan::factory()->create(['id_user' => $warga->id_user]);

        $this->put(route('admin.pengaduan.status', $p), ['status' => 'diproses'])
            ->assertRedirect(route('admin.pengaduan.show', $p))->assertSessionHas('status');

        $this->assertSame('diproses', $p->fresh()->status);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $warga->id_user]);
    }

    public function test_change_status_selesai(): void
    {
        $this->actingAsAdmin();
        $p = Pengaduan::factory()->diproses()->create();
        $this->put(route('admin.pengaduan.status', $p), ['status' => 'selesai']);
        $this->assertSame('selesai', $p->fresh()->status);
    }

    public function test_status_rejects_invalid(): void
    {
        $this->actingAsAdmin();
        $p = Pengaduan::factory()->create();
        $this->put(route('admin.pengaduan.status', $p), ['status' => 'dikirim'])->assertSessionHasErrors('status');
        $this->put(route('admin.pengaduan.status', $p), ['status' => 'ngawur'])->assertSessionHasErrors('status');
    }

    public function test_status_cannot_regress(): void
    {
        // M2: status monotonik — pengaduan selesai tak boleh mundur ke diproses.
        $this->actingAsAdmin();
        $p = Pengaduan::factory()->selesai()->create();
        $this->put(route('admin.pengaduan.status', $p), ['status' => 'diproses'])->assertSessionHas('error');
        $this->assertSame('selesai', $p->fresh()->status);
    }

    public function test_admin_lampiran_inline(): void
    {
        $this->actingAsAdmin();
        Storage::fake('local');
        Storage::disk('local')->put('pengaduan/f.jpg', 'x');
        $p = Pengaduan::factory()->create();
        $l = $p->lampiran()->create(['file_foto' => 'pengaduan/f.jpg', 'tipe_file' => 'image/jpeg']);

        $this->get(route('admin.pengaduan.lampiran', [$p, $l]))->assertOk();
    }
}
