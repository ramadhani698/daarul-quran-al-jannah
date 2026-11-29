<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\KetuaKelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRouteBindingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_berita_route_model_binding(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $berita = Berita::create([
            'judul' => 'Judul Test',
            'slug' => 'judul-test',
            'excerpt' => 'Ringkasan singkat berita',
            'konten' => 'Konten berita test',
            'tanggal_publish' => now(),
            'status' => 'terbit',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.berita.edit', $berita));
        $response->assertStatus(200);
        $response->assertSee('Judul Test');
    }

    public function test_admin_ketua_kelas_route_model_binding(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $ketua = KetuaKelas::create([
            'nama_kelas' => 'Kelas VII A',
            'nama_ketua' => 'Ahmad Syafi\'i',
            'icon' => 'book-open',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.organisasi-santri.ketua-kelas.edit', $ketua));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Syafi');
    }
}
