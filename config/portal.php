<?php

return [

    'media_disk' => env('MEDIA_DISK', 'public'),

    'seeder_passwords' => [
        'admin' => env('SEED_ADMIN_PASSWORD'),
        'editor' => env('SEED_EDITOR_PASSWORD'),
    ],

];
