<?php

namespace Tests\Feature;

use App\Actions\StoreMudabbirBulkAction;
use App\Constants\StorageConstants;
use App\Models\Alumni;
use App\Models\Carousel;
use App\Models\Galeri;
use App\Models\Mudabbir;
use App\Models\Produk;
use App\Models\User;
use App\Services\DashboardStatsService;
use App\Services\MediaUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminRefactorArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_upload_service_replaces_old_file(): void
    {
        Storage::fake(StorageConstants::DISK_PUBLIC);
        $service = app(MediaUploadService::class);

        $file1 = UploadedFile::fake()->image('old.jpg');
        $path1 = $service->replace(null, $file1, 'test-folder');
        Storage::disk(StorageConstants::DISK_PUBLIC)->assertExists($path1);

        $file2 = UploadedFile::fake()->image('new.jpg');
        $path2 = $service->replace($path1, $file2, 'test-folder');

        Storage::disk(StorageConstants::DISK_PUBLIC)->assertMissing($path1);
        Storage::disk(StorageConstants::DISK_PUBLIC)->assertExists($path2);
    }

    public function test_media_cleanup_observer_deletes_file_on_model_deletion(): void
    {
        Storage::fake(StorageConstants::DISK_PUBLIC);

        $file = UploadedFile::fake()->image('alumni.jpg');
        $path = $file->store(StorageConstants::PATH_ALUMNI, StorageConstants::DISK_PUBLIC);
        Storage::disk(StorageConstants::DISK_PUBLIC)->assertExists($path);

        $alumni = Alumni::create([
            'nama'                => 'Santri Test',
            'tahun_lulus'         => '2023',
            'profesi_atau_kampus' => 'Universitas Al-Azhar',
            'foto'                => $path,
            'tipe'                => 'sebaran',
            'is_active'           => true,
        ]);

        $alumni->delete();

        Storage::disk(StorageConstants::DISK_PUBLIC)->assertMissing($path);
    }

    public function test_dashboard_stats_service_returns_structured_summary(): void
    {
        $service = app(DashboardStatsService::class);
        $summary = $service->getSummary();

        $this->assertArrayHasKey('stats', $summary);
        $this->assertArrayHasKey('beritaPerBulan', $summary);
        $this->assertArrayHasKey('recentActivity', $summary);
        $this->assertIsArray($summary['stats']);
    }

    public function test_store_mudabbir_bulk_action_splits_and_persists_lines(): void
    {
        $action = app(StoreMudabbirBulkAction::class);
        $count = $action->execute([
            'kamar'     => 'Kamar Abu Bakar',
            'nama_list' => "Ahmad Fauzi\n\nMuhammad Rizky\n  Ali Hasan  ",
            'aktif'     => true,
        ]);

        $this->assertEquals(3, $count);
        $this->assertDatabaseHas('mudabbirs', ['nama' => 'Ahmad Fauzi', 'kamar' => 'Kamar Abu Bakar', 'urutan' => 1]);
        $this->assertDatabaseHas('mudabbirs', ['nama' => 'Muhammad Rizky', 'kamar' => 'Kamar Abu Bakar', 'urutan' => 2]);
        $this->assertDatabaseHas('mudabbirs', ['nama' => 'Ali Hasan', 'kamar' => 'Kamar Abu Bakar', 'urutan' => 3]);
    }

    public function test_handles_toggle_active_route_endpoint(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $galeri = Galeri::create([
            'judul'     => 'Galeri Test',
            'foto'      => 'test.jpg',
            'urutan'    => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.galeri.toggle-active', $galeri));

        $response->assertOk();
        $response->assertJson(['success' => true, 'is_active' => false]);
        $this->assertFalse($galeri->fresh()->is_active);
    }

    public function test_handles_reorder_route_endpoint(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $p1 = Produk::create(['nama' => 'Produk A', 'deskripsi' => 'Deskripsi A', 'kategori' => 'Kitab', 'harga' => 50000, 'gambar' => 'test_a.jpg', 'urutan' => 1]);
        $p2 = Produk::create(['nama' => 'Produk B', 'deskripsi' => 'Deskripsi B', 'kategori' => 'Kitab', 'harga' => 75000, 'gambar' => 'test_b.jpg', 'urutan' => 2]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.produk.update-order'), [
                'order' => [$p2->id, $p1->id],
            ]);

        $response->assertOk();
        $this->assertEquals(1, $p2->fresh()->urutan);
        $this->assertEquals(2, $p1->fresh()->urutan);
    }

    public function test_carousel_drag_and_drop_reorder_endpoint(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $c1 = Carousel::create(['image' => 'c1.jpg', 'order' => 1, 'is_active' => true]);
        $c2 = Carousel::create(['image' => 'c2.jpg', 'order' => 2, 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.carousel.update-order'), [
                'order' => [$c2->id, $c1->id],
            ]);

        $response->assertOk();
        $this->assertEquals(1, $c2->fresh()->order);
        $this->assertEquals(2, $c1->fresh()->order);
    }
}
