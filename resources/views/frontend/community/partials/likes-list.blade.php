{{--
Likes List Partial - used by Your Likes, Connections, and Queue AJAX responses.
Usage: @include('frontend.community.partials.likes-list', ['profiles' => $profiles])

Renders the likes__item design from HTML.
JS hooks preserved: view-profile, unlike-profile, data-id.
--}}
@foreach ($profiles as $profile)
    @php
        $imageUrl = $profile->avatar_url;
        $defaultAvatar = asset('assets/images/default-avatar.jpg');
        $firstName = $profile->first_name ?? '';
        $fullName = trim($firstName . ' ' . ($profile->last_name ?? ''));
        $grief = $profile->profile?->grief;
        $griefLabel = is_array($grief) ? implode(', ', array_filter($grief)) : $grief;
    @endphp

    <li class="likes__item" id="profile-{{ $profile->id }}">
        <div class="likes__row">
            <div class="likes__left">
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $fullName }}"
                    class="likes__avatar"
                    width="48"
                    height="48"
                    loading="lazy"
                    onerror="this.onerror=null; this.src='{{ $defaultAvatar }}';"
                >
                <div class="likes__meta">
                    <p class="likes__name">{{ $fullName }}</p>
                    <div class="likes__tags">
                        @if ($profile->profile?->relationship_type)
                            <span class="tag tag--white tag--xs">
                                {{ $profile->profile->relationship_type }}
                            </span>
                        @endif

                        @if (! empty($griefLabel))
                            <span> | </span>
                            <span class="tag tag--purple tag--xs">
                                {{ $griefLabel }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="likes__actions">
                <button
                    type="button"
                    class="btn btn--secondary-outline likes__btn view-profile"
                    data-id="{{ $profile->id }}"
                    aria-label="View profile of {{ $fullName }}"
                >
                    <span class="likes__btn-text">View&nbsp;</span>
                    <span class="likes__btn-text-profile">Profile</span>
                </button>

                @if (!empty($isConnection))
                    <a
                        href="{{ route('frontend.community.conversations', ['conversation' => $profile->uuid]) }}"
                        class="btn btn--secondary likes__btn message-profile"
                        aria-label="Message {{ $fullName }}"
                    >
                        <span>Message</span>
                    </a>
                @else
                    <button
                        type="button"
                        class="btn btn--secondary likes__btn likes__btn--unlike unlike-profile"
                        data-id="{{ $profile->id }}"
                        aria-label="Unlike {{ $fullName }}"
                    >
                        <i class="icon-Like" aria-hidden="true"></i>
                        <span>Unlike</span>
                    </button>
                @endif
            </div>
        </div>
    </li>
@endforeach
