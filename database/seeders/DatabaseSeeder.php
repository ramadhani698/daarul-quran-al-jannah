<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email    = config('admin.default_email');
        $password = config('admin.default_password');
        $name     = config('admin.default_name') ?? "Admin Daarul Qur'an";

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'ADMIN_DEFAULT_EMAIL dan ADMIN_DEFAULT_PASSWORD wajib diset di berkas .env sebelum menjalankan DatabaseSeeder.'
            );
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                'password' => bcrypt($password),
                'is_admin' => true,
            ]
        );

        $this->call([
            PlaceholderImageSeeder::class,
            CarouselSeeder::class,
            BenefitSeeder::class,
            StatSeeder::class,
            CuriculumSeeder::class,
            ExtracurricularSeeder::class,
            CharacterSeeder::class,
            SejarahSeeder::class,
            KurikulumSeeder::class,
            EvaluasiSeeder::class,
            JadwalHarianSeeder::class,
            PrestasiSeeder::class,
            AgendaSeeder::class,
            OstdaquSeeder::class,
            MudabbirSeeder::class,
            KetuaKelasSeeder::class,
            KetuaAsramaSeeder::class,
            InfoSantriSeeder::class,
            AlumniSeeder::class,
            BeritaSeeder::class,
            GaleriSeeder::class,
            ProdukSeeder::class,
        ]);
    }
}
