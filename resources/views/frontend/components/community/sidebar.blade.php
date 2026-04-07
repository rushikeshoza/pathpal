@props([
    'conversations' => [],
    'selectedConversationId' => null,
    'conversationPageSize' => 8,
    'hasMoreThreads' => false,
])

@php
    $isSuggestedRoute = request()->routeIs('frontend.community.suggested.profiles');
    $isYourLikesRoute = request()->routeIs('frontend.community.your-likes');
    $isConnectionsRoute = request()->routeIs('frontend.community.connections');
    $isQueueParentRoute = request()->routeIs('frontend.community.queue');
    $isQueueChild = $isYourLikesRoute || $isConnectionsRoute;
    $isConversationRoute = request()->routeIs('frontend.community.conversations')
        || request()->routeIs('frontend.dm.*');
@endphp

<aside class="home__sidebar" aria-label="Connections navigation">
    <section class="sidebar-connection" aria-labelledby="connection-heading">
        <h2 class="sidebar-connection__title" id="connection-heading">Connections</h2>
        <nav class="sidebar-connection__nav" aria-label="Connections">
            <ul class="sidebar-connection__list">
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
                        {{ ($isQueueParentRoute || $isQueueChild) ? 'sidebar-connection__item--active' : '' }}">
                    <a
                        href="#"
                        class="sidebar-connection__link sidebar-connection__link--parent
                            {{ $isQueueParentRoute ? 'sidebar-connection__link--active' : '' }}">
                        <span class="sidebar-connection__icon" aria-hidden="true">
                            <i class="icon-Recent-Comunity-Queue"></i>
                        </span>
                        <span class="sidebar-connection__label">Recent Community Queue</span>
                        @if(($recentQueueCount ?? 0) > 0)
                            <span
                                class="sidebar-connection__badge"
                                aria-label="{{ $recentQueueCount }} new"
                            >
                                {{ $recentQueueCount }}
                            </span>
                        @endif
                        <span class="sidebar-connection__chevron" aria-hidden="true">
                            <i class="icon-down-arrow"></i>
                        </span>
                    </a>
                    <ul class="sidebar-connection__sub-list">
                        <li class="sidebar-connection__sub-item">
                            <a
                                href="{{ route('frontend.community.your-likes') }}"
                                class="sidebar-connection__link
                                    {{ $isYourLikesRoute ? 'sidebar-connection__link--active' : '' }}">
                                <span class="sidebar-connection__label sidebar-connection__label--child">
                                    Your Likes
                                </span>
                                @if(($yourLikesCount ?? 0) > 0)
                                    <span
                                        class="sidebar-connection__badge"
                                        aria-label="{{ $yourLikesCount }} new"
                                    >
                                        {{ $yourLikesCount }}
                                    </span>
                                @endif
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
                                @if(($newConnectionsCount ?? 0) > 0)
                                    <span
                                        class="sidebar-connection__badge"
                                        aria-label="{{ $newConnectionsCount }} new"
                                    >
                                        {{ $newConnectionsCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </li>

                <li
                    class="sidebar-connection__item
                        {{ $isConversationRoute ? 'sidebar-connection__item--active' : '' }}">
                    <a
                        href="{{ route('frontend.community.conversations') }}"
                        data-conversations-toggle
                        class="sidebar-connection__link
                            {{ $isConversationRoute ? 'sidebar-connection__link--active' : '' }}">
                        <span class="sidebar-connection__icon" aria-hidden="true">
                            <i class="icon-Conversations"></i>
                        </span>
                        <span class="sidebar-connection__label">Conversations</span>
                    </a>

                    <div
                        id="conversation-sidebar-root"
                        class="community-sidebar__conversation-slot"
                        @if(! $isConversationRoute) hidden @endif>
                        @include('frontend.chat.partials.chat-list', [
                            'conversations' => $conversations,
                            'selectedConversationId' => $selectedConversationId,
                            'pageSize' => $conversationPageSize,
                            'hasMoreThreads' => $hasMoreThreads,
                        ])
                    </div>
                </li>
            </ul>
        </nav>
    </section>
</aside>
