<?php

namespace Tests\Feature\Public;

use App\Models\InformasiDesa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InformasiPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_only_terbit(): void
    {
        InformasiDesa::factory()->create(['judul' => 'Sudah Terbit']);
        InformasiDesa::factory()->draf()->create(['judul' => 'Masih Draf']);

        $this->get(route('informasi.index'))->assertOk()->assertSee('Sudah Terbit')->assertDontSee('Masih Draf');
    }

    public function test_index_category_filter(): void
    {
        InformasiDesa::factory()->create(['kategori' => 'berita', 'judul' => 'Berita A']);
        $this->get(route('informasi.index', ['kategori' => 'berita']))->assertOk()->assertSee('Berita A');
    }

    public function test_show_terbit_ok(): void
    {
        $info = InformasiDesa::factory()->create(['judul' => 'Detail Terbit']);
        $this->get(route('informasi.show', $info))->assertOk()->assertSee('Detail Terbit');
    }

    public function test_show_draf_404(): void
    {
        $info = InformasiDesa::factory()->draf()->create();
        $this->get(route('informasi.show', $info))->assertNotFound();
    }
}
