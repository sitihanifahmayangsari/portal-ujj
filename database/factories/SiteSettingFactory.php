<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SiteSetting> */
class SiteSettingFactory extends Factory
{
    protected $model = SiteSetting::class;

    public function definition(): array
    {
        return [
            'hero_badge' => 'Penerimaan Semester Genap 2026/2027 Dibuka',
            'hero_title' => 'Kuliah Berkualitas dari Mana Saja di Seluruh Nusantara',
            'hero_subtitle' => fake()->paragraph(),
            'hero_image_path' => 'images/hero_campus_learning.jpg',
            'welcome_title' => 'Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis',
            'welcome_text' => fake()->paragraph(),
            'welcome_subtext' => fake()->paragraph(),
            'rector_name' => 'Prof. Dr. Hendrawan Wijaya, M.Sc.',
            'rector_title' => 'Rektor Universitas Nusantara Jarak Jauh',
            'rector_period' => 'Periode 2024–2028',
            'rector_image_path' => 'images/rector_portrait.jpg',
            'vision' => fake()->sentence(),
            'mission' => fake()->paragraph(),
            'missions' => [
                ['icon' => 'public', 'title' => '1. Pemerataan Akses Pendidikan', 'text' => fake()->sentence()],
            ],
            'values' => [
                ['badge' => 'Inklusif', 'text' => fake()->sentence()],
            ],
            'stats' => [
                ['value' => '18.420+', 'label' => 'Mahasiswa Aktif', 'mobile_label' => 'Mahasiswa'],
            ],
            'address' => 'Jl. Pendidikan Digital No. 88, Jakarta Selatan',
            'email' => 'halo@unjj.ac.id',
            'phone' => '(021) 5000-2026',
        ];
    }
}
