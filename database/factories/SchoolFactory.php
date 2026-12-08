<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<School>
 */
class SchoolFactory extends Factory
{
    protected $model = School::class;

    public function definition(): array
    {
        return [
            'nama' => 'SMA '.fake()->unique()->numberBetween(1, 200),
            'alamat' => fake()->address(),
            'kode_unik' => Str::upper(Str::random(8)),
            'is_active' => true,
            'created_by' => null,
        ];
    }
}
