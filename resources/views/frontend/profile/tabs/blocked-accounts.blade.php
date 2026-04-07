@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/profile/tabs/blocked-accounts.blade.php --}}
<div class="profile__tab-panel is-active" data-tab-panel="blocked-accounts">
    @if($blockedUsers->isEmpty())
        <article class="card card--type-5" aria-label="No blocked accounts">
            <div class="card__text">
                <h3 class="card__title">There are no blocked accounts</h3>
                <p class="card__subtitle">
                    No one’s on your blocked list — your circle’s looking positive.
                </p>
            </div>
        </article>
    @else
        <section class="profile__likes">
            <ul class="profile__likes-list" role="list">
                @foreach($blockedUsers as $block)
                    <li class="profile__likes-item">
                        <div class="profile__likes-row">
                            <div class="profile__likes-user">
                                <img src="{{ $block->blockedUser->avatar_url }}"
                                alt="{{ $block->blockedUser->first_name }}"
                                class="profile__likes-avatar" width="48" height="48">
                                <div class="profile__likes-meta">
                                    <p class="profile__likes-name">{{ $block->blockedUser->first_name }}</p>
                                    <p class="profile__likes-subname">
                                        {{ $block->blockedUser->first_name }} {{ $block->blockedUser->last_name }}
                                    </p>
                                </div>
                            </div>
                            <div class="profile__likes-actions">
                                <button type="button"
                                        class="btn btn--secondary-outline profile__likes-btn"
                                        data-unblock-open
                                        data-user-id="{{ $block->blocked_user_id }}">
                                    Unblock
                                </button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="pagination-wrapper mt-4">
                {{ $blockedUsers->links() }}
            </div>
        </section>
    @endif
</div>
