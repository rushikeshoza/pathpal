<?php declare(strict_types=1);

namespace App\Services\Profile;

/**
 * Class ProfileOptionsService
 *
 * Provides static-like options for profile fields.
 */
final class ProfileOptionsService
{
    /**
     * @return array<string, array<int, string>>
     */
    public function getAllOptions(): array
    {
        return [
            'genders'      => ['Man', 'Woman', 'Trans man', 'Trans woman', 'Non-binary'],
            'ethnicities' => [
                'Asian', 'Black/African Descent', 'Hispanic', 'Middle Eastern',
                'LatinX', 'Caucasian', 'Indian', 'Indigenous', 'Other/Prefer not to say'
            ],
            'religions'   => [
                'Non-religious', 'Anglican', 'Baptist', 'Buddhist', 'Catholic',
                'Christian', 'Hindus', 'Jewish', 'Muslim', 'Protestant', 'Other'
            ],
            'hair_colors'  => ['Black', 'Blonde', 'Brown', 'Red', 'Grey', 'Bald', 'Mixed color'],
            'eye_colors'   => ['Blue', 'Green', 'Brown', 'Hazel', 'Grey', 'Other'],
            'edu_levels'   => [
                'High school', 'College', 'University', 'Associate\'s degree',
                'Bachelor\'s degree', 'Master\'s degree', 'Other'
            ],
            'languages'    => [
                'None', 'English', 'Spanish', 'French', 'Portuguese', 'German',
                'Italian', 'Arabic', 'Hindi', 'Mandarin', 'Dutch', 'Japanese',
                'Russian', 'Hebrew', 'Farsi', 'Urdu', 'Swedish', 'Other'
            ],
            'grief_types'  => [
                'Widowed', 'Loss of Child', 'Death of a loved one', 'Miscarriage',
                'Loss of health', 'Loss of safety (trauma)', 'Health diagnosis',
                'Divorce/end of relationship', 'Loss of independence',
                'Family related issue', 'Burn out', 'Caregiver', 'Loss of Pet', 'Other'
            ],
        ];
    }
}
