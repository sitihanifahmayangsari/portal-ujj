<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Facility> */
class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'description' => fake()->sentence(10),
            'image_path' => 'images/facility_lms.jpg',
            'icon' => 'hub',
            'long_description' => fake()->paragraph(),
            'features' => ['Akses 24 jam', 'Dukungan teknis'],
        ];
    }
}
