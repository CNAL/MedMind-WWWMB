<?php

$bookPages = ['cover' => 'COVER'];

foreach (range(1, 36) as $page) {
    $bookPages[$page] = (string) $page;
}

$bookPages['back'] = 'BACK';

return [
    'book_pages' => $bookPages,
    'model' => 'assets/media/brain.glb',
    'audio' => 'assets/media/medmind.mp3',
    'api_token' => env('MEDMIND_API_TOKEN', ''),
    'drive' => [
        'folder' => env('MEDMIND_DRIVE_FOLDER_ID', '1511ALyLJljTrzFYyeCF9DnmrbvComUun'),
        'api_key' => env('MEDMIND_DRIVE_API_KEY', ''),
        'storage' => storage_path('app/medmind-book'),
    ],
];
