<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<News> */
class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(6),
            'slug' => Str::slug(fake()->unique()->sentence(5)),
            'category' => fake()->randomElement(['Akademik', 'Beasiswa', 'Inovasi', 'Kampus']),
            'excerpt' => fake()->sentence(12),
            'body' => [
                ['type' => 'p', 'text' => fake()->paragraph()],
                ['type' => 'p', 'text' => fake()->paragraph()],
            ],
            'image_path' => 'images/news_wisuda.jpg',
            'caption' => fake()->sentence(),
            'author' => fake()->name(),
            'location' => 'Jakarta',
            'read_minutes' => fake()->numberBetween(2, 6),
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ];
    }
}
