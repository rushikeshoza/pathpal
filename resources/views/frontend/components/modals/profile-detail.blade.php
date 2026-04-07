@php
    $userProfile = $user->profile;
    $location = optional(optional($userProfile)->city)->name ?? 'Location unknown';
    $occupation = $userProfile?->occupation ?? 'Community Member';
    $avatarUrl = $user->avatar_url;
    $defaultAvatar = asset('assets/images/default-avatar.jpg');
    $isFieldVisible = static fn (string $field): bool => $userProfile?->isFieldVisible($field) ?? false;
    $griefLabel = match (true) {
        is_array($userProfile?->grief) => implode(', ', array_filter($userProfile->grief)),
        is_string($userProfile?->grief) => $userProfile->grief,
        default => null,
    };

    $age = null;
    if ($userProfile?->date_of_birth) {
        $age = \Carbon\Carbon::parse($userProfile->date_of_birth)->age;
    } elseif ($userProfile?->birth_year) {
        $age = now()->year - (int) $userProfile->birth_year;
    }


    $detailPills = collect([
        $isFieldVisible('sexuality') ? $userProfile?->sexuality : null,
        $isFieldVisible('gender') ? $userProfile?->gender : null,
        $isFieldVisible('ethnicity') ? $userProfile?->ethnicity : null,
        $isFieldVisible('religion') ? $userProfile?->religion : null,
        $isFieldVisible('hair_color') ? $userProfile?->hair_color : null,
        $isFieldVisible('eye_color') ? $userProfile?->eye_color : null,
        $isFieldVisible('education_level') ? $userProfile?->education_level : null,
        $isFieldVisible('occupation') ? $userProfile?->occupation : null,
        $isFieldVisible('spoken_languages') && is_array($userProfile?->spoken_languages)
            ? implode(', ', $userProfile->spoken_languages)
            : null,
        $isFieldVisible('children') && $userProfile?->children !== null
            ? ($userProfile->children ? 'Has kids' : 'No kids')
            : null,
        $isFieldVisible('pets') && $userProfile?->pets !== null
            ? ($userProfile->pets ? 'Has pets' : 'No pets')
            : null,
    ])->filter()->values();
@endphp

<div class="modal-profile">
    <div class="modal-profile__header">
        <div
            class="modal-profile__cover"
            style="
                background-image: url('{{ Vite::asset('resources/images/profile-popup-bg.jpg') }}');
                background-repeat: no-repeat;
                background-size: cover;
                background-position: center;
            "
        >
            {{-- In a real app, this might be a user-uploaded cover image --}}
            <svg viewBox="0 0 800 200" preserveAspectRatio="none">
                <path
                    d="M0,100 C150,200 350,0 500,100 C650,200 800,0 800,100 L800,200 L0,200 Z"
                    fill="rgba(255,255,255,0.1)"
                ></path>
            </svg>
        </div>

        <button type="button" class="modal-profile__close" onclick="closeProfileModal()">
            <i class="icon-Close"></i>
        </button>

        <div class="modal-profile__avatar-container">
            @if ($avatarUrl)
                <img
                    src="{{ $avatarUrl }}"
                    alt="{{ $user->first_name }}"
                    class="modal-profile__avatar"
                    data-fallback="{{ $defaultAvatar }}"
                >
            @else
                <div class="modal-profile__avatar modal-profile__avatar--placeholder">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                    </svg>
                </div>
            @endif
        </div>
        <div class="modal-profile__actions-top">
            @if(isset($showMessageButton) && $showMessageButton)
                <a href="{{ route('frontend.dm.show', $user->id) }}" class="btn btn--secondary-outline">Message</a>
            @endif
            @if(isset($is_liked) && $is_liked)
                <button
                    class="btn btn--secondary likes__btn likes__btn--unlike unlike-profile"
                    data-id="{{ $user->id }}"
                >
                    <i class="icon-Like" aria-hidden="true"></i>
                    <span>Unlike</span>
                </button>
            @else
                <button
                    class="btn btn--primary btn--like modal-profile__btn--like"
                    onclick="likeProfile({{ $user->id }}, true)"
                >
                    <svg fill="currentColor" width="16" height="16" viewBox="0 0 24 24">
                        <path
                            d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                            2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
                            C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5
                            c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"
                        />
                    </svg>
                    Like
                </button>
            @endif
        </div>
    </div>

    <div class="modal-profile__body">
        <h2 class="modal-profile__name">
            {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) }}
            {{ $age !== null ? ', ' . $age : '' }}
        </h2>
        <div class="modal-profile__info-basic">
            <p class="modal-profile__subinfo">{{ $location }}, {{ $occupation }}</p>

            <div class="modal-profile__tags">
                @if ($userProfile?->relationship_type && $isFieldVisible('relationship_type'))
                    <span class="tag tag--light">{{ $userProfile->relationship_type }}</span>
                @endif

                @if ($griefLabel && $isFieldVisible('grief'))
                    <span class="tag tag--primary">{{ $griefLabel }}</span>
                @endif
            </div>
        </div>

        <p class="modal-profile__headline">
            {{ $userProfile?->bio_headline ?? 'Looking for someone to share experiences with.' }}
        </p>

        <div class="modal-profile__tabs">
            <button
                type="button"
                class="modal-profile__tab is-active"
                onclick="switchTab(event, 'profile')"
            >
                Profile
            </button>
            <button
                type="button"
                class="modal-profile__tab"
                onclick="switchTab(event, 'bio')"
            >
                Bio
            </button>
            <button
                type="button"
                class="modal-profile__tab"
                onclick="switchTab(event, 'photos')"
            >
                Photos
            </button>
        </div>

        <div class="modal-profile__tab-content" id="tab-profile">
            <div class="modal-profile__details-grid">
                @forelse ($detailPills as $pill)
                    <div class="detail-pill"><i class="icon-Children"></i> {{ $pill }}</div>
                @empty
                    <div class="detail-pill">Profile details not available</div>
                @endforelse
            </div>
        </div>

        <div class="modal-profile__tab-content is-hidden" id="tab-bio">
            <div class="modal-profile__text-content">
            <h4 class="modal-profile__sub-title">Bio</h4>
            <p>{{ $userProfile?->bio ?? 'No bio provided.' }}</p>

            @if($userProfile?->morning_motivation)
                <h4 class="modal-profile__sub-title" style="margin-top: 1.5rem;">What gets you up?</h4>
                <p>{{ $userProfile?->morning_motivation }}</p>
            @endif

            @if($userProfile?->future_plans)
                <h4 class="modal-profile__sub-title" style="margin-top: 1.5rem;">Plans & goals</h4>
                <p>{{ $userProfile?->future_plans }}</p>
            @endif
        </div>
        </div>

        <div class="modal-profile__tab-content is-hidden" id="tab-photos">
            <div class="modal-profile__photos-grid">
                @if ($user->photos->isNotEmpty())
                    @foreach ($user->photos as $photo)
                        @php
                            $photoUrl = $photo->url;
                        @endphp
                        <div class="photo-item">
                            <img src="{{ $photoUrl }}" alt="Profile" data-fallback-hide>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No additional photos.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.querySelector('.modal-profile');
        if (!modal) return;

        modal.querySelectorAll('img[onerror]').forEach(img => {
            img.removeAttribute('onerror');
        });

        modal.querySelectorAll('img').forEach(img => {
            img.addEventListener('error', function() {
                this.onerror = null;
                if (this.hasAttribute('data-fallback')) {
                    this.src = this.getAttribute('data-fallback');
                } else if (this.hasAttribute('data-fallback-hide')) {
                    this.style.display = 'none';
                }
            }, { once: true });
        });
    })();
</script>
