<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Class UserProfile
 *
 * Model representing a user's profile details.
 *
 * @package App\Models
 */
class UserProfile extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var string The database connection for the model.
     */
    protected $connection = 'pgsql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'mobile_country_code',
        'mobile_number',
        'address',
        'postal_code',
        'date_of_birth',
        'birth_year',
        'country_id',
        'state_id',
        'city_id',
        'gender',
        'sexuality',
        'ethnicity',
        'religion',
        'hair_color',
        'eye_color',
        'occupation',
        'education_level',
        'spoken_languages',
        'children',
        'pets',
        'bio_headline',
        'bio',
        'relationship_type',
        'gender_preference',
        'show_sexuality',
        'grief',
        'morning_motivation',
        'future_plans',
        'show_gender',
        'show_sexuality',
        'show_ethnicity',
        'show_religion',
        'show_education_level',
        'show_children',
        'show_pets',
        'show_occupation',
        'show_relationship_type',
        'show_grief',
        'show_hair_color',
        'show_eye_color',
        'show_spoken_languages',
        'show_location',
        'show_age',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'spoken_languages'       => 'array',
        'grief'                  => 'array',
        'children'               => 'boolean',
        'pets'                   => 'boolean',
        'show_gender'            => 'boolean',
        'show_sexuality'         => 'boolean',
        'show_ethnicity'         => 'boolean',
        'show_religion'          => 'boolean',
        'show_education_level'   => 'boolean',
        'show_children'          => 'boolean',
        'show_pets'              => 'boolean',
        'show_occupation'        => 'boolean',
        'show_relationship_type' => 'boolean',
        'show_grief'             => 'boolean',
        'show_hair_color'        => 'boolean',
        'show_eye_color'         => 'boolean',
        'show_spoken_languages'  => 'boolean',
        'show_age'               => 'boolean',
        'show_location'          => 'boolean',
        'date_of_birth'          => 'date',
    ];

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();

            $actorId = self::frontendUserIdForAudit();
            if ($actorId !== null) {
                $model->created_by = $actorId;
            }
        });

        static::updating(function ($model) {
            $actorId = self::frontendUserIdForAudit();
            if ($actorId !== null) {
                $model->updated_by = $actorId;
            }
        });

        static::deleting(function ($model) {
            $actorId = self::frontendUserIdForAudit();
            if ($actorId !== null) {
                $model->deleted_by = $actorId;
                $model->save();
            }
        });
    }

    /**
     * Audit FKs point at users.id; admin staff use admin_users and must not be written here.
     *
     * @return int|null
     */
    private static function frontendUserIdForAudit(): ?int
    {
        $guard = Auth::guard('web');
        $user = $guard->check() ? $guard->user() : null;
        $id = $user instanceof User ? (int) $user->getAuthIdentifier() : 0;

        return $id > 0 && User::query()->whereKey($id)->exists() ? $id : null;
    }

    /**
     * Get the user that owns the profile.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the country associated with the profile.
     *
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the state associated with the profile.
     *
     * @return BelongsTo
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Get the city associated with the profile.
     *
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
    /**
     * Check if a specific profile field is visible to others.
     *
     * @param  string  $field
     * @return bool
     */
    public function isFieldVisible(string $field): bool
    {
        $visibilityField = "show_" . $field;

        return (bool) ($this->{$visibilityField} ?? true);
    }
}
