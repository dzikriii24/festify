<?php

return [
    'name' => 'Festify',
    'manifest' => [
        'name' => env('APP_NAME', 'Festify'),
        'short_name' => 'Festify',
        'start_url' => '/',
        'background_color' => '#F9FAFB', // Warna background body
        'theme_color' => '#FF2A6D',      // Warna Pink utama (Status bar HP)
        'display' => 'standalone',
        'orientation'=> 'any',
        'status_bar'=> '#FF2A6D',
        'icons' => [
            '72x72' => [
                'path' => '/assets/icons/icon-72x72.png', // Perhatikan path-nya
                'purpose' => 'any'
            ],
            '96x96' => [
                'path' => '/assets/icons/icon-96x96.png',
                'purpose' => 'any'
            ],
            '128x128' => [
                'path' => '/assets/icons/icon-128x128.png',
                'purpose' => 'any'
            ],
            '144x144' => [
                'path' => '/assets/icons/icon-144x144.png',
                'purpose' => 'any'
            ],
            '152x152' => [
                'path' => '/assets/icons/icon-152x152.png',
                'purpose' => 'any'
            ],
            '192x192' => [
                'path' => '/assets/icons/icon-192x192.png',
                'purpose' => 'any'
            ],
            '384x384' => [
                'path' => '/assets/icons/icon-384x384.png',
                'purpose' => 'any'
            ],
            '512x512' => [
                'path' => '/assets/icons/icon-512x512.png',
                'purpose' => 'any'
            ],
        ],
    ]
];