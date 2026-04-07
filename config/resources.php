<?php

return [
    'temporary_url_expiry_minutes' => (int) env('RESOURCE_TEMP_URL_EXPIRY_MINUTES', 10),
    'uploads' => [
        'chunk_size_bytes' => 5 * 1024 * 1024,
        'image_path' => 'resources/images',
        'audio_path' => 'resources/audio',
        'pdf_path' => 'resources/pdfs',
        'disk' => env('RESOURCE_UPLOAD_DISK', 's3'),
        'fallback_disk' => env('RESOURCE_UPLOAD_FALLBACK_DISK', 'public'),
    ],
];
