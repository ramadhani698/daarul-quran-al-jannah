<?php

namespace Tests\Feature;

use App\Models\BenefitImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BenefitImageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_access_manage_page(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/benefit-images/manage')
            ->assertOk();
    }

    public function test_store_or_update_saves_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/benefit-images/manage', [
                'left_image'   => UploadedFile::fake()->image('left.jpg'),
                'center_image' => UploadedFile::fake()->image('center.jpg'),
                'right_image'  => UploadedFile::fake()->image('right.jpg'),
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('benefit_images', 3);
        $this->assertDatabaseHas('benefit_images', ['position' => 'left']);
        $this->assertDatabaseHas('benefit_images', ['position' => 'center']);
        $this->assertDatabaseHas('benefit_images', ['position' => 'right']);
    }

    public function test_store_or_update_replaces_existing_image(): void
    {
        Storage::fake('public');

        // Buat record awal untuk posisi left
        $existing = BenefitImage::create([
            'position' => 'left',
            'image'    => 'benefit-images/old.jpg',
        ]);

        $this->actingAs($this->admin())
            ->post('/admin/benefit-images/manage', [
                'left_image' => UploadedFile::fake()->image('new-left.jpg'),
            ])
            ->assertRedirect();

        // Record lama harus ter-replace, bukan duplikat
        $this->assertDatabaseCount('benefit_images', 1);
        $this->assertDatabaseMissing('benefit_images', ['image' => 'benefit-images/old.jpg']);
    }
}
