<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rapat>
 */
class RapatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_rapat' => $this->faker->company() . ' Meeting',
            'divisi_penyelenggara' => $this->faker->bs(),
            'ruang_rapat' => 'Ruang ' . $this->faker->buildingNumber(),
            'waktu_rapat' => $this->faker->dateTimeBetween('+1 week', '+2 months'),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }
}
