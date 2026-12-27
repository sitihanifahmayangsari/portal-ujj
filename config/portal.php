<?php

return [

    'upload_disk' => env('PORTAL_UPLOAD_DISK', 'public'),

    'seeder_passwords' => [
        'admin' => env('SEED_ADMIN_PASSWORD'),
        'editor' => env('SEED_EDITOR_PASSWORD'),
    ],

];
