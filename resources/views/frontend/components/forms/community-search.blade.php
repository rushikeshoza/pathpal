<div class="community-search">
    <form action="{{ $action ?? '#' }}" method="GET" class="community-search__form">
        <div class="community-search__input-wrapper">
            <span class="community-search__icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" name="query" placeholder="Search..." value="{{ request('query') }}"
                class="community-search__input">
        </div>
    </form>
</div>
