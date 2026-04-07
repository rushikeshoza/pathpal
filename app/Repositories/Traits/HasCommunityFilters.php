<?php

declare (strict_types = 1);

namespace App\Repositories\Traits;

/**
 * Shares reusable filters for community profile queries.
 */
trait HasCommunityFilters
{
    private const OPEN_TO_ALL = 'Open to All';

    /**
     * Limit results to profiles matching the preferred gender.
     *
     * @param mixed $query
     * @param string $gender
     * @return mixed
     */
    protected function applyGenderFilter($query, string $gender)
    {
        if (strtolower($gender) === strtolower(self::OPEN_TO_ALL)) {
            return $query;
        }

        return $query->whereHas('profile', function ($q) use ($gender) {
            $q->selectRaw('1')->where(function ($sub) use ($gender) {
                $sub->where('gender', $gender)
                    ->orWhereRaw('LOWER(gender) = ?', [strtolower(self::OPEN_TO_ALL)]);
            });
        });
    }

    /**
     * Limit results to profiles matching the preferred relationship type.
     *
     * @param mixed $query
     * @param string $relationshipType
     * @return mixed
     */
    protected function applyRelationshipTypeFilter($query, string $relationshipType)
    {
        if (strtolower($relationshipType) === strtolower(self::OPEN_TO_ALL)) {
            return $query;
        }

        return $query->whereHas('profile', function ($q) use ($relationshipType) {
            $q->selectRaw('1')->where(function ($sub) use ($relationshipType) {
                $sub->where('relationship_type', $relationshipType)
                    ->orWhereRaw('LOWER(relationship_type) = ?', [strtolower(self::OPEN_TO_ALL)]);
            });
        });
    }

    /**
     * Apply the advanced preference filters that depend on the authenticated user's data.
     *
     * @param mixed $query
     * @param mixed $user
     * @return void
     */
    protected function applyAdvancedMatching($query, $user): void
    {
        if (! $user) {
            return;
        }

        $user->loadMissing(['profile', 'preference', 'profile.city']);
        $preference = $user->preference;

        if (! $preference) {
            return;
        }

        $this->applyAgeRangeFilter($query, $preference);
        $this->applyGriefFilter($query, $user);
        $this->applyChildrenFilter($query, $preference);
        $this->applyPetsFilter($query, $preference);
        $this->applyEthnicityFilter($query, $preference);
        $this->applyReligionFilter($query, $preference);
        $this->applyEducationLevelFilter($query, $preference);
        $this->applyDistanceFilter($query, $user, $preference);
    }

    /**
     * Filter results by the requested age range.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyAgeRangeFilter($query, $preference): void
    {
        if (! $preference->min_age && ! $preference->max_age) {
            return;
        }

        $query->whereHas('profile', function ($q) use ($preference) {
            $currentYear = now()->year;

            if ($preference->min_age) {
                $maxBirthYear = $currentYear - $preference->min_age;
                $q->where('birth_year', '<=', $maxBirthYear);
            }

            if ($preference->max_age) {
                $minBirthYear = $currentYear - $preference->max_age;
                $q->where('birth_year', '>=', $minBirthYear);
            }
        });
    }

    /**
     * Match grief type when the preference requires it.
     *
     * @param mixed $query
     * @param mixed $user
     * @return void
     */
    protected function applyGriefFilter($query, $user): void
    {
        if ($user->preference?->match_grief && !empty($user->profile?->grief)) {
            $query->whereHas('profile', function ($q) use ($user) {
                $griefs = (array) $user->profile->grief;
                $q->where(function ($sub) use ($griefs) {
                    foreach ($griefs as $grief) {
                        $sub->orWhereJsonContains('grief', $grief);
                    }
                });
            });
        }
    }

    /**
     * Filter by the children preference when it is explicitly set.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyChildrenFilter($query, $preference): void
    {
        if ($preference->children !== null) {
            $query->whereHas('profile', function ($q) use ($preference) {
                $q->selectRaw('1')->where('children', $preference->children);
            });
        }
    }

    /**
     * Filter by the pets preference when it is explicitly set.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyPetsFilter($query, $preference): void
    {
        if ($preference->pets !== null) {
            $query->whereHas('profile', function ($q) use ($preference) {
                $q->selectRaw('1')->where('pets', $preference->pets);
            });
        }
    }

    /**
     * Filter by ethnicity unless the preference is open-ended.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyEthnicityFilter($query, $preference): void
    {
        if (
            $preference->ethnicity
            && strtolower($preference->ethnicity) !== strtolower(self::OPEN_TO_ALL)
        ) {
            $query->whereHas('profile', function ($q) use ($preference) {
                $q->selectRaw('1')->where(function ($sub) use ($preference) {
                    $sub->where('ethnicity', $preference->ethnicity)
                        ->orWhereRaw('LOWER(ethnicity) = ?', [strtolower(self::OPEN_TO_ALL)]);
                });
            });
        }
    }

    /**
     * Filter by religion unless the preference is open-ended.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyReligionFilter($query, $preference): void
    {
        if (
            $preference->religion
            && strtolower($preference->religion) !== strtolower(self::OPEN_TO_ALL)
        ) {
            $query->whereHas('profile', function ($q) use ($preference) {
                $q->selectRaw('1')->where(function ($sub) use ($preference) {
                    $sub->where('religion', $preference->religion)
                        ->orWhereRaw('LOWER(religion) = ?', [strtolower(self::OPEN_TO_ALL)]);
                });
            });
        }
    }

    /**
     * Filter by education level unless the preference is open-ended.
     *
     * @param mixed $query
     * @param mixed $preference
     * @return void
     */
    protected function applyEducationLevelFilter($query, $preference): void
    {
        if (
            $preference->education_level
            && strtolower($preference->education_level) !== strtolower(self::OPEN_TO_ALL)
        ) {
            $query->whereHas('profile', function ($q) use ($preference) {
                $q->selectRaw('1')->where(function ($sub) use ($preference) {
                    $sub->where(
                        'education_level',
                        $preference->education_level
                    )->orWhereRaw('LOWER(education_level) = ?', [strtolower(self::OPEN_TO_ALL)]);
                });
            });
        }
    }

    /**
     * Apply a radius filter using the user's city coordinates.
     *
     * @param mixed $query
     * @param mixed $user
     * @param mixed $preference
     * @return void
     */
    protected function applyDistanceFilter($query, $user, $preference): void
    {
        if (
            ! $preference->max_distance_km
            || $preference->max_distance_km === self::OPEN_TO_ALL
        ) {
            return;
        }

        $userLatitude  = $user->profile?->city?->latitude;
        $userLongitude = $user->profile?->city?->longitude;

        if (! $userLatitude || ! $userLongitude) {
            return;
        }

        $maxDistance = (int) filter_var(
            $preference->max_distance_km,
            FILTER_SANITIZE_NUMBER_INT
        );

        if (! $maxDistance) {
            return;
        }

        $query->whereHas('profile.city', function ($q) use (
            $userLatitude,
            $userLongitude,
            $maxDistance
        ) {
            $q->selectRaw('1')->whereRaw(
                <<<'SQL'
(6371 * acos(
    cos(radians(?))
    * cos(radians(latitude))
    * cos(radians(longitude) - radians(?))
    + sin(radians(?)) * sin(radians(latitude))
)) <= ?
SQL,
                [$userLatitude, $userLongitude, $userLatitude, $maxDistance]
            );
        });
    }

    /**
     * Apply a case-insensitive name search.
     *
     * @param mixed $query
     * @param string $search
     * @return void
     */
    protected function applySearch($query, string $search): void
    {
        $term = '%' . $search . '%';

        $query->where(function ($q) use ($term) {
            $q->whereRaw('first_name ILIKE ?', [$term])
                ->orWhereRaw('last_name ILIKE ?', [$term])
                ->orWhereRaw(
                    "(first_name || ' ' || last_name) ILIKE ?",
                    [$term]
                );
        });
    }
}
