<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Announcement> */
class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(6),
            'slug' => Str::slug(fake()->unique()->sentence(5)),
            'badge' => fake()->randomElement(['Penting', 'Ujian', 'Sistem', 'Akademik']),
            'excerpt' => fake()->sentence(12),
            'body' => [
                ['type' => 'p', 'text' => fake()->paragraph()],
            ],
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }
}
