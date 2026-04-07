@php
    use Illuminate\Support\Facades\Storage;
    $user = $profile; // Alias for convenience
    $userProfile = $user->profile ?? null;
    $userPreference = $user->preference ?? null;

    $relationshipTag = optional($userPreference)->relationship_type ?? 'Friendship';
    $location = optional(optional($userProfile)->city)->name ?? 'Location unknown';
    $occupation = $userProfile->occupation ?? 'Community Member';
@endphp

<div class="profile-card" id="profile-card-{{ $user->id }}">
    <!-- Profile Image Section -->
    <div class="profile-card__media">
        @if($user->avatar)
            <img
                src="{{
                    $user->presigned_avatar
                    ?? (str_starts_with($user->avatar, 'http')
                        ? $user->avatar
                        : Storage::url($user->avatar))
                }}"
                alt="{{ $user->first_name }}"
                class="profile-card__img"
            >
        @else
            <div class="profile-card__placeholder">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0
                         00-7-7z" />
                </svg>
            </div>
        @endif

        <!-- Tags Overlay -->
        <div class="profile-card__overlay-top">
            @if($userProfile && $userProfile->isFieldVisible('relationship_type'))
                <span class="profile-card__tag">
                    {{ $relationshipTag }}
                </span>
            @endif
        </div>

        @if($userProfile && $userProfile->morning_motivation && $userProfile->isFieldVisible('morning_motivation'))
            <div class="profile-card__overlay-bottom">
                <p class="profile-card__motivation">
                    "{{ $userProfile->morning_motivation }}"
                </p>
            </div>
        @endif
    </div>

    <!-- Content Section -->
    <div class="profile-card__content">
        <h3 class="profile-card__title">
            {{ $user->first_name }} {{ $user->last_name }}
            @if($userProfile && $userProfile->birth_year && $userProfile->isFieldVisible('birth_year'))
                <span>
                    {{ date('Y') - $userProfile->birth_year }}
                </span>
            @endif
        </h3>

        <div class="profile-card__info-list">
            <div class="profile-card__info-item">
                <div class="profile-card__icon-box">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.
                             244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                {{ $location }}
            </div>

            @if($userProfile && $userProfile->isFieldVisible('occupation'))
                <div class="profile-card__info-item">
                    <div class="profile-card__icon-box">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-
                                 point745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5
                                 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2
                                 2 0 002 2z"/>
                        </svg>
                    </div>
                    {{ $occupation }}
                </div>
            @endif
        </div>

        <p class="profile-card__bio">
            {{ $userProfile->bio_headline ?? $userProfile->bio ?? 'Ready to connect and share experiences.' }}
        </p>

        <!-- Actions -->
        <div class="profile-card__actions">
            <button class="profile-card__btn profile-card__btn--like
                           community-card__btn--like" data-id="{{ $user->id }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5
                         4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.
                         364 0z"/>
                </svg>
                Like
            </button>
            <button class="profile-card__btn profile-card__btn--view view-profile" data-id="{{ $user->id }}">
                View
            </button>
        </div>
    </div>
</div>
