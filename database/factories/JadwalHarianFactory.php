<?php

namespace Database\Factories;

use App\Models\JadwalHarian;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalHarianFactory extends Factory
{
    protected $model = JadwalHarian::class;

    public function definition(): array
    {
        return [
            'jam_mulai'   => '06:00',
            'jam_selesai' => '07:00',
            'kegiatan'    => $this->faker->sentence(3),
            'urutan'      => $this->faker->numberBetween(1, 20),
        ];
    }
}
