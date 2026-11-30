<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class AdminBladeComponentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_header_component_renders_correctly(): void
    {
        $view = $this->blade(
            '<x-admin.page-header title="Judul Halaman" subtitle="Deskripsi subteks" createRoute="/admin/test/create" createLabel="Tambah Item" />'
        );

        $view->assertSee('Judul Halaman');
        $view->assertSee('Deskripsi subteks');
        $view->assertSee('Tambah Item');
        $view->assertSee('/admin/test/create');
    }

    public function test_page_header_component_supports_custom_actions_slot(): void
    {
        $view = $this->blade(
            '<x-admin.page-header title="Judul Dengan Aksi">
                <x-slot:actions>
                    <button class="custom-action-btn">Ekspor Data</button>
                </x-slot:actions>
            </x-admin.page-header>'
        );

        $view->assertSee('Judul Dengan Aksi');
        $view->assertSee('Ekspor Data');
        $view->assertSee('custom-action-btn');
    }

    public function test_table_component_renders_head_body_and_filters(): void
    {
        $view = $this->blade(
            '<x-admin.table>
                <x-slot:filters>
                    <input type="text" name="search_test" placeholder="Filter..." />
                </x-slot:filters>
                <x-slot:head>
                    <tr><th>Nama</th><th>Aksi</th></tr>
                </x-slot:head>
                <tr><td>Baris Data 1</td><td>Edit</td></tr>
            </x-admin.table>'
        );

        $view->assertSee('Filter...');
        $view->assertSee('Nama');
        $view->assertSee('Baris Data 1');
    }

    public function test_stat_card_component_renders_label_value_and_subtext(): void
    {
        $view = $this->blade(
            '<x-admin.stat-card icon="newspaper" label="Total Artikel" value="120" subtext="artikel terbit" color="default" />'
        );

        $view->assertSee('Total Artikel');
        $view->assertSee('120');
        $view->assertSee('artikel terbit');
        $view->assertSee('bg-primary-50');

        // Test semantic colors
        $viewSuccess = $this->blade('<x-admin.stat-card icon="check" label="Sukses" value="10" color="success" />');
        $viewSuccess->assertSee('bg-emerald-50');

        $viewWarning = $this->blade('<x-admin.stat-card icon="edit" label="Warning" value="5" color="warning" />');
        $viewWarning->assertSee('bg-amber-50');

        $viewDanger = $this->blade('<x-admin.stat-card icon="alert-circle" label="Error" value="2" color="danger" />');
        $viewDanger->assertSee('bg-red-50');

        $viewNeutral = $this->blade('<x-admin.stat-card icon="inbox" label="Draft" value="1" color="neutral" size="sm" />');
        $viewNeutral->assertSee('bg-gray-50');
    }

    public function test_empty_state_component_renders_title_description_and_button(): void
    {
        $view = $this->blade(
            '<x-admin.empty-state icon="inbox" title="Data Masih Kosong" description="Silakan buat data baru" createRoute="/admin/item/create" createLabel="Buat Baru" />'
        );

        $view->assertSee('Data Masih Kosong');
        $view->assertSee('Silakan buat data baru');
        $view->assertSee('Buat Baru');
        $view->assertSee('/admin/item/create');
    }

    public function test_form_error_component_renders_validation_message(): void
    {
        $errorBag = new \Illuminate\Support\ViewErrorBag();
        $messageBag = new \Illuminate\Support\MessageBag(['email' => ['Email wajib diisi']]);
        $errorBag->put('default', $messageBag);

        // Without error: should be empty
        view()->share('errors', new \Illuminate\Support\ViewErrorBag());
        $viewWithoutError = $this->blade('<x-form.error name="password" />');
        $viewWithoutError->assertDontSee('Email wajib diisi');

        // With error: should render error message
        view()->share('errors', $errorBag);
        $viewWithError = $this->blade('<x-form.error name="email" />');
        $viewWithError->assertSee('Email wajib diisi');
    }

    public function test_migrated_admin_index_pages_render_without_errors(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $routes = [
            '/dashboard',
            '/admin/alumni',
            '/admin/berita',
            '/admin/galeri',
            '/admin/produk',
            '/admin/carousel',
            '/admin/benefit',
            '/admin/extracurricular-categories',
            '/admin/extracurriculars',
            '/admin/info-akademik/agenda',
            '/admin/info-akademik/evaluasi',
            '/admin/info-akademik/jadwal-harian',
            '/admin/info-akademik/prestasi',
            '/admin/info-santri',
            '/admin/organisasi-santri/ostdaqu',
            '/admin/organisasi-santri/ketua-kelas',
            '/admin/organisasi-santri/ketua-asrama',
            '/admin/stats',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($admin)->get($route);
            $response->assertOk();
        }
    }

    public function test_badge_component_renders_semantic_variants(): void
    {
        $success = $this->blade('<x-admin.badge variant="success">Aktif</x-admin.badge>');
        $success->assertSee('Aktif');
        $success->assertSee('bg-emerald-50 text-emerald-700');

        $neutral = $this->blade('<x-admin.badge variant="neutral">Nonaktif</x-admin.badge>');
        $neutral->assertSee('Nonaktif');
        $neutral->assertSee('bg-gray-100 text-gray-700');

        $warning = $this->blade('<x-admin.badge variant="warning">Draf</x-admin.badge>');
        $warning->assertSee('Draf');
        $warning->assertSee('bg-amber-50 text-amber-700');

        $danger = $this->blade('<x-admin.badge variant="danger">Dihapus</x-admin.badge>');
        $danger->assertSee('Dihapus');
        $danger->assertSee('bg-red-50 text-red-700');

        $primary = $this->blade('<x-admin.badge variant="primary">Kategori</x-admin.badge>');
        $primary->assertSee('Kategori');
        $primary->assertSee('bg-primary-50 text-primary-700');
    }

    public function test_action_dropdown_component_renders_edit_and_delete_links(): void
    {
        $view = $this->blade(
            '<x-admin.action-dropdown editUrl="/admin/test/1/edit" deleteUrl="/admin/test/1" itemName="Item Uji" />'
        );

        $view->assertSee('/admin/test/1/edit');
        $view->assertSee('/admin/test/1');
        $view->assertSee('Edit');
        $view->assertSee('Hapus');
        $view->assertSee('Item Uji');
    }

    public function test_toggle_switch_component_renders_active_and_url(): void
    {
        $view = $this->blade(
            '<x-admin.toggle-switch :active="true" url="/admin/test/1/toggle" label="Toggle Uji" />'
        );

        $view->assertSee('/admin/test/1/toggle');
        $view->assertSee('bg-emerald-500');
        $view->assertSee('Toggle Uji');
    }

    public function test_form_toggle_component_renders_input_with_label(): void
    {
        $view = $this->blade(
            '<x-admin.form-toggle name="is_active" label="Aktifkan Konten" description="Keterangan saklar" :checked="true" />'
        );

        $view->assertSee('name="is_active"', false);
        $view->assertSee('Aktifkan Konten');
        $view->assertSee('Keterangan saklar');
    }
}

