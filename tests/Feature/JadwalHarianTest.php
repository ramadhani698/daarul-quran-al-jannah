<?php

namespace Tests\Feature;

use App\Models\JadwalHarian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalHarianTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_index(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/info-akademik/jadwal-harian')
            ->assertOk();
    }

    public function test_admin_can_create_jadwal_harian(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/info-akademik/jadwal-harian', [
                'jam_mulai'   => '05:00',
                'jam_selesai' => '06:00',
                'kegiatan'    => 'Shalat Subuh Berjamaah',
                'urutan'      => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('jadwal_harians', [
            'kegiatan' => 'Shalat Subuh Berjamaah',
        ]);
    }

    public function test_create_fails_when_required_fields_missing(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/info-akademik/jadwal-harian', [])
            ->assertSessionHasErrors(['jam_mulai', 'jam_selesai', 'kegiatan']);
    }

    public function test_create_fails_when_jam_selesai_before_jam_mulai(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/info-akademik/jadwal-harian', [
                'jam_mulai'   => '10:00',
                'jam_selesai' => '09:00',
                'kegiatan'    => 'Test',
                'urutan'      => 1,
            ])
            ->assertSessionHasErrors('jam_selesai');
    }

    public function test_admin_can_view_edit_form(): void
    {
        $jadwal = JadwalHarian::factory()->create([
            'jam_mulai'   => '07:00',
            'jam_selesai' => '08:00',
            'kegiatan'    => 'KBM',
            'urutan'      => 1,
        ]);

        $this->actingAs($this->admin())
            ->get("/admin/info-akademik/jadwal-harian/{$jadwal->id}/edit")
            ->assertOk()
            ->assertSee('KBM');
    }
}
