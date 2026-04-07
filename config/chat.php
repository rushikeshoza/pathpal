<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Max File Uploads
    |--------------------------------------------------------------------------
    | Controls how many files a user can attach per message.
    */
    'max_file_uploads' => (int) env('MAX_FILE_UPLOADS', 1),

    /*
    |--------------------------------------------------------------------------
    | Max File Size (MB)
    |--------------------------------------------------------------------------
    | Maximum compressed image size allowed per message attachment.
    */
    'max_file_size_mb' => (int) env('MAX_FILE_SIZE_MB', 5),

    /*
    |--------------------------------------------------------------------------
    | Attachment Disk
    |--------------------------------------------------------------------------
    | Storage disk used for persisted direct-message attachments.
    */
    'attachment_disk' => env('CHAT_ATTACHMENT_DISK', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Attachment Path Prefix
    |--------------------------------------------------------------------------
    | Base object path used for direct-message attachments.
    */
    'attachment_path' => env('CHAT_ATTACHMENT_PATH', 'dm-attachments'),

    /*
    |--------------------------------------------------------------------------
    | Multipart Part Size (Bytes)
    |--------------------------------------------------------------------------
    | Chunk size used for direct uploads to S3. S3 requires at least 5 MB.
    */
    'multipart_part_size_bytes' => (int) env('CHAT_MULTIPART_PART_SIZE_BYTES', 5 * 1024 * 1024),

    /*
    |--------------------------------------------------------------------------
    | Temporary URL TTL (Minutes)
    |--------------------------------------------------------------------------
    | Lifetime for presigned attachment URLs shown in chat.
    */
    'attachment_presigned_url_ttl_minutes' => (int) env('CHAT_ATTACHMENT_PRESIGNED_URL_TTL_MINUTES', 20),
];
