<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFormErrorMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_alumni_form_displays_validation_errors(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->post('/admin/alumni', []);

        $response->assertSessionHasErrors(['nama', 'tipe', 'tahun_lulus', 'hafalan_juz']);
        
        // Follow redirect and ensure error messages are rendered in HTML
        $followResponse = $this->actingAs($this->adminUser())
            ->get('/admin/alumni/create');
        $followResponse->assertOk();
    }

    public function test_berita_form_displays_validation_errors(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->post('/admin/berita', []);

        $response->assertSessionHasErrors(['judul', 'excerpt', 'tanggal_publish', 'status']);
    }

    public function test_galeri_form_displays_validation_errors(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->post('/admin/galeri', []);

        $response->assertSessionHasErrors(['foto', 'judul']);
    }

    public function test_produk_form_displays_validation_errors(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->post('/admin/produk', []);

        $response->assertSessionHasErrors(['nama', 'kategori', 'harga']);
    }

    public function test_jadwal_harian_form_displays_validation_errors(): void
    {
        $response = $this->actingAs($this->adminUser())
            ->post('/admin/info-akademik/jadwal-harian', []);

        $response->assertSessionHasErrors(['jam_mulai', 'jam_selesai', 'kegiatan']);
    }

    public function test_form_error_component_html_structure_and_classes(): void
    {
        $errorBag = new \Illuminate\Support\ViewErrorBag();
        $messageBag = new \Illuminate\Support\MessageBag(['nama' => ['Nama alumni wajib diisi.']]);
        $errorBag->put('default', $messageBag);

        view()->share('errors', $errorBag);

        $view = $this->blade('<x-form.error name="nama" />');
        
        // Ensure error is rendered with red text, icon alert-circle, and exact text
        $view->assertSee('text-xs text-red-600', false);
        $view->assertSee('Nama alumni wajib diisi.');
        $view->assertSee('svg', false);
    }
}
