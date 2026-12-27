<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Media
{
    public static function disk(): string
    {
        return (string) config('portal.upload_disk', 'public');
    }

    public static function store(UploadedFile $file, string $folder = 'uploads'): string
    {
        return $file->store($folder, self::disk());
    }

    public static function url(?string $path): string
    {
        if (blank($path)) {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, 'images/')) {
            return asset($path);
        }

        try {
            return Storage::disk(self::disk())->url($path);
        } catch (\Throwable) {
            return asset($path);
        }
    }
}
