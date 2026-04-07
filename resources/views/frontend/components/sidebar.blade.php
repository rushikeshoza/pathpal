@props([])

<aside class="home__sidebar" aria-label="Workshop calendar and upcoming">
    <section class="sidebar__block" aria-labelledby="calendar-heading">
        <h2 class="sidebar__title" id="calendar-heading">Workshop Calendar</h2>
        <div class="calendar" id="calendar">
            <div class="calendar__header">
                <button type="button" class="calendar__nav-btn" id="calendarPrev"
                    aria-label="Previous month">&#10094;</button>
                <h2 class="calendar__title" id="calendarMonthYear">October 2025</h2>
                <button type="button" class="calendar__nav-btn" id="calendarNext"
                    aria-label="Next month">&#10095;</button>
            </div>
            <div class="calendar__weekdays" aria-hidden="true">
                <span>Mon</span>
                <span>Tue</span>
                <span>Wed</span>
                <span>Thu</span>
                <span>Fri</span>
                <span>Sat</span>
                <span>Sun</span>
            </div>
            <div class="calendar__days" id="calendarDays" role="grid" aria-label="Calendar days"></div>
            <div class="calendar__stats">
                <div class="calendar__stat">
                    <h3 class="calendar__stat-value">6</h3>
                    <p class="calendar__stat-label">Active days</p>
                </div>
                <div class="calendar__stat">
                    <h3 class="calendar__stat-value">4</h3>
                    <p class="calendar__stat-label">Workshops</p>
                </div>
                <div class="calendar__stat">
                    <h3 class="calendar__stat-value">1</h3>
                    <p class="calendar__stat-label">Week streak</p>
                </div>
            </div>
            <h2 class="sidebar__workshops" id="progress-heading">
                Workshops this month
                <span class="sidebar__workshops-muted">2 of 3 remaining</span>
            </h2>
        </div>
    </section>

    <section class="sidebar__block sidebar__block--scheduled" id="scheduled" aria-labelledby="scheduled-heading">
        <div class="sidebar__progress-wrap">
            <div class="sidebar__progress-circle" aria-hidden="true" role="img" aria-label="3 of 5 workshops">
                <svg class="sidebar__progress-svg" viewBox="0 0 72 72" width="72" height="72"
                    style="--progress-percent: 85">
                    <circle class="sidebar__progress-track" cx="36" cy="36" r="31" fill="none" stroke-width="5" />
                    <circle class="sidebar__progress-fill" cx="36" cy="36" r="31" fill="none" stroke-width="5"
                        stroke-linecap="round" />
                </svg>
                <span class="sidebar__progress-value">3</span>
            </div>
            <p class="sidebar__progress-label">Doing great!</p>
            <p class="sidebar__progress-sublabel">3/5 Workshops</p>
        </div>

        <div class="sidebar__scheduled">
            <h2 class="sidebar__title" id="scheduled-heading">Scheduled &amp; Upcoming</h2>
            <div class="sidebar__cards">
                <article class="card card--type-4 sidebar__card">
                    <div class="card__inner">
                        <div class="card__thumb">
                            <img src="{{ Vite::asset('resources/images/workshop-card.jpg') }}" alt="Instructor"
                                class="card__image" width="200" height="200" />
                        </div>
                        <div class="card__content">
                            <div class="card__status-row">
                                <span class="status-tag status-tag--live status-tag--extra-small">
                                    <span class="status-tag__dot" aria-hidden="true"></span>
                                    Live
                                </span>
                                <span
                                    class="status-tag status-tag--solid-active status-tag--clickable
                                           status-tag--extra-small">Booked
                                    &#10003;</span>
                            </div>
                            <h3 class="card__title">Understanding Anxiety &amp; the Role of Stress</h3>
                            <p class="card__datetime">Sat, Oct 18, 2025 | <span class="card__time">4:30PM</span></p>
                            <p class="card__author">Joshua Fletcher</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</aside>
