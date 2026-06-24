<?php

namespace Tests\Unit;

use App\Models\Notifikasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kirim_creates_single_notification(): void
    {
        $u = $this->warga();
        Notifikasi::kirim((int) $u->id_user, 'Halo');
        $this->assertDatabaseHas('notifikasi', ['id_user' => $u->id_user, 'pesan' => 'Halo', 'dibaca' => false]);
    }

    public function test_kirim_ke_admin_only_admins(): void
    {
        $admin1 = $this->admin();
        $admin2 = $this->admin();
        $warga = $this->warga();

        Notifikasi::kirimKeAdmin('Pesan admin');

        $this->assertDatabaseCount('notifikasi', 2);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $admin1->id_user, 'pesan' => 'Pesan admin']);
        $this->assertDatabaseHas('notifikasi', ['id_user' => $admin2->id_user, 'pesan' => 'Pesan admin']);
        $this->assertDatabaseMissing('notifikasi', ['id_user' => $warga->id_user]);
    }
}
