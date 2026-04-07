{{--
Community Profile Card Component.
Usage: <x-frontend::community.profile-card :profile="$profile" />

Renders card--type-9 design from HTML.
All existing JS hooks preserved: data-id, view-profile class, like-profile class.
--}}
@php
    $imageUrl = $profile->avatar_url;
    $fullName = trim(($profile->first_name ?? '') . ' ' . ($profile->last_name ?? ''));

    $profileDetails = $profile->profile;
    $age = null;

    if ($profileDetails?->date_of_birth) {
        $age = \Carbon\Carbon::parse($profileDetails->date_of_birth)->age;
    } elseif ($profileDetails?->birth_year) {
        $age = now()->year - (int) $profileDetails->birth_year;
    }

    $city = $profileDetails?->city?->name ?? '';
    $occupation = $profileDetails?->occupation ?? '';
    $headline = $profileDetails?->bio_headline ?: $profileDetails?->bio;
    $tags = [];

    if ($profileDetails?->relationship_type && $profileDetails->isFieldVisible('relationship_type')) {
        $val = $profileDetails->relationship_type;
        is_array($val) ? $tags = array_merge($tags, $val) : $tags[] = $val;
    }

    if ($profileDetails?->grief && $profileDetails->isFieldVisible('grief')) {
        $val = $profileDetails->grief;
        is_array($val) ? $tags = array_merge($tags, $val) : $tags[] = $val;
    }

    $cardType = $attributes->get('type', 'card--type-9');
    $showClose = $attributes->get('showClose', true);
@endphp

<article class="card {{ $cardType }}" id="profile-{{ $profile->id }}">
    <div class="card__media">
        @if($showClose)
            <span
                class="card__close-icon remove-profile"
                data-id="{{ $profile->id }}"
                aria-label="Dismiss suggestion"
            >
                <i class="icon-Close" aria-hidden="true"></i>
            </span>
        @endif

        <img
            src="{{ $imageUrl }}"
            alt="{{ $fullName }}"
            class="card__image"
            width="300"
            height="350"
            loading="lazy"
            onerror="this.onerror=null; this.src='{{ asset('assets/images/default-avatar.jpg') }}';"
        >

        <div class="card__overlay">
            <div class="card__pill-row">
                @foreach ($tags as $index => $tag)
                    @php
                        $statusTagClass = $index === 0
                            ? 'status-tag--live-white'
                            : 'status-tag--solid-primary status-tag--clickable';
                    @endphp
                    <span
                        class="status-tag {{ $statusTagClass }} status-tag--extra-small"
                    >
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            <div class="card__profile-info">
                <p class="card__profile-name">
                    {{ $fullName }}{{ $age !== null ? ', ' . $age : '' }}
                </p>
                <p class="card__profile-meta">
                    {{ collect([$city, $occupation])->filter()->implode(', ') }}
                </p>

                @if ($headline)
                    <p class="card__profile-desc">
                        {{ \Illuminate\Support\Str::limit($headline, 80) }}
                    </p>
                @endif

                <div class="card__profile-actions">
                    <button
                        type="button"
                        class="btn btn--white view-profile"
                        data-id="{{ $profile->id }}"
                        aria-label="View profile of {{ $fullName }}"
                    >
                        View Profile
                    </button>
                    <button
                        type="button"
                        class="btn btn--secondary card__like-btn like-profile"
                        data-id="{{ $profile->id }}"
                        aria-label="Like {{ $fullName }}"
                    >
                        <span class="card__like-icon" aria-hidden="true">
                            <i class="icon-Like"></i>
                        </span>
                        Like
                    </button>
                </div>
            </div>
        </div>
    </div>
</article>
