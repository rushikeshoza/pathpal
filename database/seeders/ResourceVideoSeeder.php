<?php declare(strict_types=1);

// database/seeders/ResourceVideoSeeder.php

namespace Database\Seeders;

use App\Models\ResourceVideo;
use Illuminate\Database\Seeder;

/**
 * Breathwork catalog paths relative to the file-store root (no pathpal-file-store/ prefix).
 */
class ResourceVideoSeeder extends Seeder
{
    /**
     * Relative paths under the bucket / disk (same pattern as resources/images, etc.).
     */
    private const VIDEO_PATHS = [
        'resources/breathwork-videos/Pathpal_Breathwork_Abstract_720.mov',
        'resources/breathwork-videos/Pathpal_Breathwork_Water_720.mov',
        'resources/breathwork-videos/Pathpal_Breathwork_Clouds_720.mov',
    ];

    private const RESOURCE_VIDEO_NAMES = [
        "Breathwork Abstract",
        "Breathwork Water",
        "Breathwork Clouds",
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::VIDEO_PATHS as $index => $videoPath) {
            ResourceVideo::query()->firstOrCreate(
                ['video_url' => $videoPath],
                [
                    'name' => self::RESOURCE_VIDEO_NAMES[$index],
                    'is_active' => true,
                    'status' => 'ACTIVE',
                ]
            );
        }
    }

}
