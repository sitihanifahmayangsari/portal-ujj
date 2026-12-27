<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'hero_badge', 'hero_title', 'hero_subtitle', 'hero_image_path',
    'welcome_title', 'welcome_text', 'welcome_subtext',
    'rector_name', 'rector_title', 'rector_period', 'rector_image_path',
    'vision', 'mission', 'missions', 'values', 'stats',
    'address', 'email', 'phone',
])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'values' => 'array',
            'stats' => 'array',
        ];
    }
}
