<?php

declare(strict_types=1);

// app/Models/User.php

namespace App\Models;

use App\Enums\SubscriptionStatusEnum;
use App\Enums\UserTypeEnum;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Class User
 *
 * Model representing a user.
 *
 * @package App\Models
 */
class User extends BaseModel implements
    AuthenticatableContract,
    AuthorizableContract,
    CanResetPasswordContract
{
    use HasApiTokens;
    use Notifiable;
    use SoftDeletes;
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;
    use MustVerifyEmail;

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'pgsql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'pending_email',
        'password',
        'account_type',
        'workplace_id',
        'stripe_customer_id',
        'status',
        'avatar',
        'email_verified_at',
        'email_verification_token',
        'email_verification_expires_at',
        'email_verification_sent_at',
        'forgot_password_token',
        'forgot_password_expires_at',
        'forgot_password_sent_at',
        'compliance_status',
        'is_anonymous',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at'                    => 'datetime:Y-m-d h:i:s',
        'updated_at'                    => 'datetime:Y-m-d h:i:s',
        'email_verified_at'             => 'datetime',
        'email_verification_expires_at' => 'datetime',
        'email_verification_sent_at'    => 'datetime',
        'forgot_password_expires_at'    => 'datetime',
        'forgot_password_sent_at'       => 'datetime',
        'password'                      => 'hashed',
        'is_anonymous'                  => 'boolean',
    ];

    /**
     * Get the latest issued Sanctum token for this user.
     *
     * @return PersonalAccessToken|null
     */
    public function token(): ?PersonalAccessToken
    {
        return $this->tokens()->latest('id')->first();
    }

    /**
     * Get the user's profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * Get the user's photos.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function photos(): HasMany
    {
        return $this->hasMany(UserPhoto::class);
    }

    /**
     * Get the user's preferences.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    /**
     * Get the likes sent by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function senderLikes(): HasMany
    {
        return $this->hasMany(UserLike::class, 'sender');
    }

    /**
     * Get the likes received by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function receiverLikes(): HasMany
    {
        return $this->hasMany(UserLike::class, 'receiver');
    }

    /**
     * Get connections where this user is user_one.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function connectionsAsUserOne(): HasMany
    {
        return $this->hasMany(UserConnection::class, 'user_one');
    }

    /**
     * Get connections where this user is user_two.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function connectionsAsUserTwo(): HasMany
    {
        return $this->hasMany(UserConnection::class, 'user_two');
    }

    /**
     * Get profiles hidden by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hiddenProfiles(): HasMany
    {
        return $this->hasMany(UserHiddenProfile::class, 'user_id');
    }

    /**
     * Get the blocks initiated by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function blockedUsers(): HasMany
    {
        return $this->hasMany(UserBlock::class, 'blocker_user_id');
    }

    /**
     * Get the blocks received by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function blockedByUsers(): HasMany
    {
        return $this->hasMany(UserBlock::class, 'blocked_user_id');
    }

    /**
     * Get the subscription associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function subscription(): HasOne
    {
        return $this->hasOne(UserSubscription::class);
    }

    /**
     * Get the computed avatar URL, prioritizing profile photos and S3 resolution.
     *
     * @return string
     */
    public function getAvatarUrlAttribute(): string
    {
        /** @var \App\Contracts\IUserPhotoPresignedUrlService $service */
        $service = app(\App\Contracts\IUserPhotoPresignedUrlService::class);
        $service->appendToUsers(collect([$this]));

        $url = $this->presigned_avatar ?: $this->avatar;

        if (!$url) {
            return asset('assets/images/default-avatar.jpg');
        }

        return str_starts_with((string) $url, 'http') || str_starts_with((string) $url, '/storage')
            ? (string) $url
            : asset('storage/' . $url);
    }

    /**
     * Determine if the user should see the subscription upgrade card.
     *
     * @return bool
     */
    public function shouldShowUpgradeCard(): bool
    {
        return strtolower((string) $this->account_type) === UserTypeEnum::INDIVIDUAL->value
            && ($this->subscription?->status !== SubscriptionStatusEnum::ACTIVE->value);
    }

    /**
     * Get the user's type.
     *
     * @return string
     */
    public function getAccountTypeAttribute(): string
    {
        return strtolower((string) ($this->attributes['account_type'] ?? ''));
    }

    /**
     * Get the user's workplace.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function workplace(): BelongsTo
    {
        return $this->belongsTo(Workplace::class);
    }
}
