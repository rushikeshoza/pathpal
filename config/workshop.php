<?php

return [
    'max_capacity' => 1000,
    'datetime' => [
        'local_format' => 'Y-m-d H:i',
        'db_format_fallback' => 'Y-m-d H:i:s',
    ],
    'uploads' => [
        'image_max_kb' => 5120,
        'video_max_kb' => 51200,
        'recording_max_kb' => 512000,
        'image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'video_mimes' => ['mp4', 'mov'],
        'recording_mimes' => ['mp4', 'mov'],
        'image_path' => 'workshops/images',
        'video_path' => 'workshops/videos',
        'recording_path' => 'workshops/recordings',
        'recording_multipart_part_size_bytes' => (int) env('WORKSHOP_RECORDING_MULTIPART_PART_BYTES', 10 * 1024 * 1024),
        'disk' => env('WORKSHOP_UPLOAD_DISK', 's3'),
        'fallback_disk' => env('WORKSHOP_UPLOAD_FALLBACK_DISK', 'public'),
    ],
    'timezones' => [
        'UTC',
        'EST',
        'PST',
        'IST',
    ],
];
