@php
    $initialThreads = array_slice($conversations ?? [], 0, $pageSize ?? 8);
@endphp

<div id="conversation-sidebar-panel" class="conversation-sidebar-panel">
    <div class="conversation-sidebar-panel__search">
        <span class="conversation-sidebar-panel__search-icon" aria-hidden="true">
           <i class="icon icon-Search"></i>
        </span>
        <input type="search"
               id="conversation-search"
               class="conversation-sidebar-panel__search-input"
               placeholder="Search"
               aria-label="Search conversations"
               data-conversation-search>
    </div>

    <p id="conversation-search-empty" class="conversation-sidebar-panel__empty">
        No search results found. Please try again with a different search query.
    </p>

    <div class="conversation-sidebar-panel__threads">
        <div id="conversation-thread-container">
            @foreach($initialThreads as $thread)
                <div class="conversation-thread-item">
                    <button
                        type="button"
                        class="conversation-thread {{ $selectedConversationId === $thread['id'] ? 'is-active' : '' }}"
                        data-conversation-thread
                        data-user-id="{{ $thread['id'] }}"
                        data-user-uuid="{{ $thread['uuid'] ?? '' }}"
                    >
                        @if($thread['avatar_url'])
                            <img src="{{ $thread['avatar_url'] }}"
                                 alt="{{ $thread['name'] }}"
                                 class="conversation-thread__avatar-image">
                        @else
                            <span class="conversation-thread__avatar">{{ $thread['initials'] }}</span>
                        @endif

                        <span class="conversation-thread__content">
                            <span class="conversation-thread__top-row">
                                <span class="conversation-thread__name">{{ $thread['name'] }}</span>
                                <span
                                    class="conversation-thread__time
                                        {{ $thread['unread_count'] > 0 ? 'has-unread' : '' }}">
                                    {{ $thread['time_label'] }}
                                </span>
                            </span>
                            <span class="conversation-thread__bottom-row">
                                <span
                                    class="conversation-thread__preview
                                        {{ $thread['unread_count'] > 0 ? 'has-unread' : '' }}">
                                    {{ $thread['preview'] }}
                                </span>
                                @if($thread['unread_count'] > 0)
                                    <span class="conversation-thread__count">{{ $thread['unread_count'] }}</span>
                                @else
                                    <span class="conversation-thread__status" aria-hidden="true">
                                        <i class="icon-check-mark"></i>
                                    </span>
                                @endif
                            </span>
                        </span>
                    </button>
                </div>
            @endforeach
        </div>

        <div id="conversation-scroll-trigger"
             class="conversation-sidebar-panel__trigger"
             @if(! ($hasMoreThreads ?? false)) hidden @endif>
            <div class="infinite-scroll-loader">
                <div class="spinner"></div>
            </div>
        </div>
    </div>
</div>
