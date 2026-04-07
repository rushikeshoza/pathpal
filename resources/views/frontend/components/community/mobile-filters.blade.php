@php
    $isQueueChild = request()->routeIs('frontend.community.your-likes')
        || request()->routeIs('frontend.community.connections');
    $isSuggestedRoute = request()->routeIs('frontend.community.suggested.profiles');
    $isQueueRoute = request()->routeIs('frontend.community.queue');
    $isYourLikesRoute = request()->routeIs('frontend.community.your-likes');
    $isConnectionsRoute = request()->routeIs('frontend.community.connections');
    $isConversationRoute = request()->routeIs('frontend.community.conversations');
@endphp

<div class="home__filter-btns" role="group" aria-label="Filter options">
    <div class="home__filter-calendar-trigger-wrap">
        <button type="button"
                class="btn btn--secondary-outline btn--xs home__filter-likes-btn"
                aria-haspopup="true"
                aria-expanded="false"
                aria-controls="likesDropdownWrap">
            @if($isYourLikesRoute)
                Your Likes
            @elseif($isConnectionsRoute)
                New Connections
            @elseif($isQueueRoute)
                Recent Community Queue
            @elseif($isConversationRoute)
                Conversations
            @else
                Suggested Profiles
            @endif
            <span class="home__filter-btn-chevron" aria-hidden="true">
                <i class="icon-down-arrow"></i>
            </span>
        </button>

        <div class="home__filter-likes-dropdown" id="likesDropdownWrap" aria-hidden="true">
            <section class="sidebar-connection sidebar-connection--dropdown"
                     aria-labelledby="connection-heading-mobile">
                <h2 class="sidebar-connection__title" id="connection-heading-mobile">
                    Connections <i class="icon-Close" aria-hidden="true"></i>
                </h2>
                <nav class="sidebar-connection__nav" aria-label="Connections (mobile)">
                    <ul class="sidebar-connection__list" role="list">
                        <li class="sidebar-connection__item">
                            <a
                                href="{{ route('frontend.community.suggested.profiles') }}"
                                class="sidebar-connection__link
                                    {{ $isSuggestedRoute ? 'sidebar-connection__link--active' : '' }}">
                                <span class="sidebar-connection__icon" aria-hidden="true">
                                    <i class="icon-suggested-profiles"></i>
                                </span>
                                <span class="sidebar-connection__label">Suggested Profiles</span>
                            </a>
                        </li>

                        <li
                            class="sidebar-connection__item sidebar-connection__item--has-children
                                {{ ($isQueueRoute || $isQueueChild) ? 'sidebar-connection__item--active' : '' }}">
                            <a
                                href="#"
                                class="sidebar-connection__link sidebar-connection__link--parent
                                    {{ $isQueueRoute ? 'sidebar-connection__link--active' : '' }}">
                                <span class="sidebar-connection__icon" aria-hidden="true">
                                    <i class="icon-Recent-Comunity-Queue"></i>
                                </span>
                                <span class="sidebar-connection__label">Recent Community Queue</span>
                                <span class="sidebar-connection__chevron" aria-hidden="true">
                                    <i class="icon-down-arrow"></i>
                                </span>
                            </a>
                            <ul class="sidebar-connection__sub-list" role="list">
                                <li class="sidebar-connection__sub-item">
                                    <a
                                        href="{{ route('frontend.community.your-likes') }}"
                                        class="sidebar-connection__link
                                            {{ $isYourLikesRoute ? 'sidebar-connection__link--active' : '' }}">
                                        <span class="sidebar-connection__label sidebar-connection__label--child">
                                            Your Likes
                                        </span>
                                    </a>
                                </li>
                                <li class="sidebar-connection__sub-item">
                                    <a
                                        href="{{ route('frontend.community.connections') }}"
                                        class="sidebar-connection__link
                                            {{ $isConnectionsRoute ? 'sidebar-connection__link--active' : '' }}">
                                        <span class="sidebar-connection__label sidebar-connection__label--child">
                                            New Connections
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-connection__item">
                            <a
                                href="{{ route('frontend.community.conversations') }}"
                                class="sidebar-connection__link
                                    {{ $isConversationRoute ? 'sidebar-connection__link--active' : '' }}">
                                <span class="sidebar-connection__icon" aria-hidden="true">
                                    <i class="icon-Conversations"></i>
                                </span>
                                <span class="sidebar-connection__label">Conversations</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </section>
        </div>
    </div>
    <a href="{{ route('frontend.profile.index') }}"
       class="btn btn--secondary-outline btn--xs home__filter-btn">Filter Preferences</a>
</div>
