{{-- resources/views/frontend/components/mobile-sidebar.blade.php --}}
@auth
    @php
        $webLabels = trans('workshop.labels');
    @endphp

    <div class="home__filter-calendar-trigger-wrap">
        <button
            type="button"
            class="btn btn--secondary-outline btn--xs home__filter-btn"
            id="workshopCalendarBtn"
            aria-expanded="false"
            aria-haspopup="true"
            aria-label="Workshop Calendar"
        >
            {{ $webLabels['workshop_calendar'] ?? 'Workshop Calendar' }}
            <span class="home__filter-btn-chevron" aria-hidden="true"><i class="icon-down-arrow"></i></span>
        </button>
        <!-- Workshop Calendar Dropdown Container (Mobile) -->
        <div class="home__filter-calendar-dropdown" id="calendarDropdownWrap" aria-hidden="true"></div>
    </div>

    <button type="button" class="btn btn--secondary-outline btn--xs home__filter-btn" id="scheduledBtn">
        {{ $webLabels['scheduled'] ?? 'Scheduled' }}
    </button>

    <!-- Scheduled Slide Panel (Mobile) -->
    <div class="home__scheduled-panel" id="scheduledPanel" aria-hidden="true">
        <div class="home__scheduled-panel-inner">
            <button
                type="button"
                class="home__scheduled-panel-back"
                id="scheduledPanelBack"
                aria-label="Back"
            >
                <svg
                    class="home__scheduled-panel-back-icon"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                {{ trans('workshop.actions.back') ?? 'Back' }}
            </button>
            <div class="home__scheduled-panel-content" id="scheduledPanelContent"></div>
        </div>
    </div>
@endauth
