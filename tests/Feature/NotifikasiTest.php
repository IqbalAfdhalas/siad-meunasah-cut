<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_own_newest_first(): void
    {
        $warga = $this->actingAsWarga();
        Notifikasi::create(['id_user' => $warga->id_user, 'pesan' => 'Lama', 'tanggal' => now()->subDay(), 'dibaca' => false]);
        Notifikasi::create(['id_user' => $warga->id_user, 'pesan' => 'Baru', 'tanggal' => now(), 'dibaca' => false]);
        Notifikasi::create(['id_user' => $this->warga()->id_user, 'pesan' => 'PunyaOrang', 'tanggal' => now(), 'dibaca' => false]);

        $res = $this->get(route('notifikasi.index'))->assertOk()->assertViewHas('belumDibaca', 2);
        $res->assertSee('Baru')->assertDontSee('PunyaOrang');
        $res->assertSeeInOrder(['Baru', 'Lama']);
    }

    public function test_baca_marks_single(): void
    {
        $warga = $this->actingAsWarga();
        $n = Notifikasi::create(['id_user' => $warga->id_user, 'pesan' => 'x', 'tanggal' => now(), 'dibaca' => false]);
        $this->put(route('notifikasi.baca', $n))->assertSessionHas('status');
        $this->assertTrue($n->fresh()->dibaca);
    }

    public function test_baca_cross_user_403(): void
    {
        $this->actingAsWarga();
        $n = Notifikasi::create(['id_user' => $this->warga()->id_user, 'pesan' => 'x', 'tanggal' => now(), 'dibaca' => false]);
        $this->put(route('notifikasi.baca', $n))->assertForbidden();
        $this->assertFalse($n->fresh()->dibaca);
    }

    public function test_baca_semua(): void
    {
        $warga = $this->actingAsWarga();
        Notifikasi::create(['id_user' => $warga->id_user, 'pesan' => 'a', 'tanggal' => now(), 'dibaca' => false]);
        Notifikasi::create(['id_user' => $warga->id_user, 'pesan' => 'b', 'tanggal' => now(), 'dibaca' => false]);
        $other = $this->warga();
        Notifikasi::create(['id_user' => $other->id_user, 'pesan' => 'c', 'tanggal' => now(), 'dibaca' => false]);

        $this->put(route('notifikasi.baca-semua'))->assertSessionHas('status');
        $this->assertSame(0, Notifikasi::where('id_user', $warga->id_user)->where('dibaca', false)->count());
        $this->assertSame(1, Notifikasi::where('id_user', $other->id_user)->where('dibaca', false)->count());
    }

    public function test_guest_redirected(): void
    {
        $this->get(route('notifikasi.index'))->assertRedirect(route('login'));
    }
}
