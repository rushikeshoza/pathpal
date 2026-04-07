@props([
    'conversations' => [],
    'selectedConversationId' => null,
    'conversationPageSize' => 8,
])

@php
    $currentRoute = Route::currentRouteName();
    $isConversationRoute = str_contains($currentRoute, 'chat')
        || str_contains($currentRoute, 'dm');
    $isQueueRoute = str_contains($currentRoute, 'community.queue')
        || str_contains($currentRoute, 'your-likes')
        || str_contains($currentRoute, 'connections');
@endphp

<aside class="community-sidebar">
    <div class="community-sidebar__group">
        <h5 class="community-sidebar__group-title">CONNECTIONS</h5>
        <ul class="community-sidebar__nav">
            <li class="community-sidebar__item">
                <a
                    href="{{ route('frontend.community.suggested.profiles') }}"
                    class="community-sidebar__link
                        {{ $currentRoute === 'frontend.community.suggested.profiles' ? 'is-active' : '' }}">
                    <span class="community-sidebar__icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0
                                   0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018
                                   0z" />
                        </svg>
                    </span>
                    Suggested Profiles
                </a>
            </li>
            <li class="community-sidebar__item">
                <div
                    class="community-sidebar__link-wrapper
                        {{ $isQueueRoute ? 'is-expanded' : '' }}">
                    <a
                        href="#"
                        class="community-sidebar__link
                            {{ $currentRoute === 'frontend.community.queue' ? 'is-active' : '' }}">
                        <span class="community-sidebar__icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m1
                                       4 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M
                                       7 7h10" />
                            </svg>
                        </span>
                        Recent Community Queue
                        <span class="badge badge--primary ml-auto">5</span>
                    </a>

                    <ul class="community-sidebar__sub-nav">
                        <li class="community-sidebar__sub-item">
                            <a
                                href="{{ route('frontend.community.your-likes') }}"
                                class="community-sidebar__sub-link
                                    {{ $currentRoute === 'frontend.community.your-likes' ? 'is-active' : '' }}">
                                Your Likes
                            </a>
                        </li>
                        <li class="community-sidebar__sub-item">
                            <a
                                href="{{ route('frontend.community.connections') }}"
                                class="community-sidebar__sub-link
                                    {{ $currentRoute === 'frontend.community.connections' ? 'is-active' : '' }}">
                                New Connections
                                <span class="badge badge--secondary ml-auto">5</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li
                class="community-sidebar__item community-sidebar__item--conversations
                    {{ $isConversationRoute ? 'is-open' : '' }}">
                <a
                    href="#"
                    data-conversations-toggle
                    class="community-sidebar__link community-sidebar__link--conversation
                        {{ $isConversationRoute ? 'is-active' : '' }}">
                    <span class="community-sidebar__icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0
                                   012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </span>
                    Conversations
                </a>

                <div
                    id="conversation-sidebar-root"
                    class="community-sidebar__conversation-slot"
                    @if(! $isConversationRoute) hidden @endif>
                    @include('frontend.chat.partials.chat-list', [
                        'conversations' => $conversations,
                        'selectedConversationId' => $selectedConversationId,
                        'pageSize' => $conversationPageSize,
                    ])
                </div>
            </li>
        </ul>
    </div>
</aside>
