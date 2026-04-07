@extends('frontend.layouts.app')

@push('styles')
    @vite(['resources/scss/frontend/pages/home.scss'])
@endpush


@section('title', 'Dashboard')


@section('content')
    <div class="home__main-top">
      <div class="home__search-wrap">
        <span class="home__search-label" aria-hidden="true">
          <i class="icon-Search"></i>
        </span>
        <input type="search" class="home__search" placeholder="Search" aria-label="Search" />
      </div>
      <div class="home__greeting">
        <h1 class="home__greeting-title">
            Hi
            <span class="home__greeting-name">{{ auth()->user()->first_name }}</span>
        </h1>
        <p class="home__greeting-subtitle">One small step forward is still progress.</p>
      </div>
    </div>
    <div class="home__filter-btns" role="group" aria-label="Filter options">
      <div class="home__filter-calendar-trigger-wrap">
        <button
            type="button"
            class="btn btn--secondary-outline btn--xs home__filter-btn"
            id="workshopCalendarBtn"
            aria-expanded="false"
            aria-haspopup="true"
            aria-label="Workshop Calendar"
        >
          Workshop Calendar
          <span class="home__filter-btn-chevron" aria-hidden="true"><i class=" icon-down-arrow"></i></span>
        </button>
        <div class="home__filter-calendar-dropdown" id="calendarDropdownWrap" aria-hidden="true"></div>
      </div>
      <button
          type="button"
          class="btn btn--secondary-outline btn--xs home__filter-btn"
          id="scheduledBtn"
      >
          Scheduled
      </button>
    </div>
    <!-- Featured / Upcoming Workshops -->
    <!-- Featured / Upcoming Workshops -->
    @if($featuredWorkshop || count($upcomingWorkshops) > 0)
    <section class="home__section home__section--featured" aria-labelledby="featured-heading">
      @if($featuredWorkshop)
      <div class="home__scroll-left">
        <h2 class="home__section-title" id="featured-heading">Featured</h2>
        <article class="card">
            <div class="card__media">
              <img
                src="{{ $featuredWorkshop->workshop_image ?? asset('assets/images/workshop-card.jpg') }}"
                alt="{{ $featuredWorkshop->title }}"
                class="card__image"
                width="360"
                height="450"
              />
              @if($featuredWorkshop->is_live)
              <span class="card__badge status-tag status-tag--live-white status-tag--extra-small">
                <span class="status-tag__dot" aria-hidden="true"></span>
                Live
              </span>
              @else
              <span class="card__badge status-tag status-tag--solid-primary status-tag--extra-small">
                Scheduled
              </span>
              @endif
              <div class="card__actions">
                @if($featuredWorkshop->is_booked)
                  <span class="status-tag status-tag--booked status-tag--extra-small">Booked</span>
                  <a href="{{ route('frontend.workshops.detail', $featuredWorkshop->uuid) }}"
                     class="btn btn--secondary">
                    View
                  </a>
                @else
                  <a href="{{ route('frontend.workshops.detail', $featuredWorkshop->uuid) }}"
                     class="btn btn--secondary">
                    Explore Workshop
                  </a>
                @endif
              </div>
            </div>
            <div class="card__body">
              <h3 class="card__title">{{ $featuredWorkshop->title }}</h3>
              <p class="card__author">{{ $featuredWorkshop->coach['coach_name'] ?? 'N/A' }}</p>
            </div>
          </article>
      </div>
      @endif

      @if(count($upcomingWorkshops) > 0)
      <div class="home__scroll home__scroll--workshops">
        <div class="home__section-head">
          <h2 class="home__section-title" id="upcoming-heading">Upcoming Workshops</h2>
          <a href="{{ route('frontend.workshops.index') }}" class="home__see-all">See All</a>
        </div>
        <div class="home__scroll-content">
            @foreach($upcomingWorkshops as $workshop)
            <article class="card">
              <div class="card__media">
                <img
                    src="{{ $workshop->workshop_image ?? asset('assets/images/workshop-card.jpg') }}"
                    alt="{{ $workshop->title }}"
                    class="card__image"
                    width="360"
                    height="450"
                />
                @if($workshop->is_live ?? false)
                <span class="card__badge status-tag status-tag--live-white status-tag--extra-small">
                  <span class="status-tag__dot" aria-hidden="true"></span>
                  Live
                </span>
                @else
                <span class="card__badge status-tag status-tag--solid-primary status-tag--extra-small">
                  Scheduled
                </span>
                @endif
                <div class="card__actions">
                  @if($workshop->is_booked ?? false)
                    <span class="status-tag status-tag--booked status-tag--extra-small">Booked</span>
                    <a href="{{ route('frontend.workshops.detail', $workshop->uuid) }}" class="btn btn--secondary">
                      View
                    </a>
                  @else
                    <a href="{{ route('frontend.workshops.detail', $workshop->uuid) }}"
                       class="btn btn--secondary">
                      Explore Workshop
                    </a>
                  @endif
                </div>
              </div>
              <div class="card__body">
                <h3 class="card__title">{{ $workshop->title }}</h3>
                <p class="card__author">{{ $workshop->coach['coach_name'] ?? 'N/A' }}</p>
              </div>
            </article>
            @endforeach
        </div>
      </div>
      @endif
    </section>
    @endif

    <!-- Recently Viewed -->
    <section class="home__section" aria-labelledby="recent-heading">
      <div class="home__section-head">
        <h2 class="home__section-title" id="recent-heading">Recently Viewed</h2>
      </div>
      @forelse($recentlyViewedResources as $resource)
        @if($loop->first) <div class="home__scroll home__scroll--resources"> @endif
          <article class="card card--type-3 resource-card recently-viewed-card"
                   data-id="{{ $resource->id }}"
                   data-uuid="{{ $resource->uuid }}"
                   data-type="{{ $resource->resource_type }}"
                   data-media-url="{{ $resource->media->first()?->file_url ?? '' }}"
                   data-url="#">
            <div class="card__media">
              <img
                  src="{{ $resource->display_image_url ?? asset('assets/images/workshop-card.jpg') }}"
                  alt="{{ $resource->title }}"
                  class="card__image"
                  width="230"
                  height="177"
              />
              <div class="card__overlay">
                <div class="card__pill-row">
                  <span class="status-tag status-tag--solid-primary status-tag--clickable status-tag--extra-small">
                      {{ $resource->category?->name ?? 'Resource' }}
                  </span>
                </div>
                <button type="button" class="btn btn--white">View Now <span aria-hidden="true">&rarr;</span></button>
              </div>
            </div>
            <div class="card__body">
              <p class="card__title">{{ $resource->title }}</p>
            </div>
          </article>
        @if($loop->last) </div> @endif
      @empty
        <article class="card card--type-5" aria-label="No recent views">
          <div class="card__text">
            <h3 class="card__title">There are no recent views</h3>
            <p class="card__subtitle">
              Your journey starts with a single step. Explore our resources to begin.
            </p>
            <a href="#"
               class="btn btn--secondary card__cta">Explore Resources</a>
          </div>
        </article>
      @endforelse
    </section>

    <!-- Suggested Profiles -->
    <section class="home__section" aria-labelledby="profiles-heading">
      <div class="home__section-head">
        <h2 class="home__section-title" id="profiles-heading">
          Suggested Profiles
          <span class="home__section-info" aria-label="More information">i</span>
        </h2>
        <a href="{{ route('frontend.community.suggested.profiles') }}" class="home__see-all">See All</a>
      </div>
      <div class="home__scroll home__scroll--profiles" id="profiles-grid">
        @forelse($suggestedProfiles as $profile)
            <x-frontend::community.profile-card :profile="$profile" type="card--type-2" :showClose="false" />
        @empty
            <div class="community-empty" style="text-align:center; padding: 2rem 1rem; width: 100%;">
                <p class="community-empty__text">No profiles found based on your preferences.</p>
            </div>
        @endforelse
      </div>
    </section>

    <!-- Resources -->
    <section class="home__section" aria-labelledby="resources-heading">
      <div class="home__section-head">
        <h2 class="home__section-title" id="resources-heading">Resources</h2>
        <a href="#" class="home__see-all">See All</a>
      </div>
      <div class="home__scroll home__scroll--resources">
        @foreach($latestResources as $resource)
          <article class="card card--type-3 resource-card latest-resource-card"
                   data-id="{{ $resource->id }}"
                   data-uuid="{{ $resource->uuid }}"
                   data-type="{{ $resource->resource_type }}"
                   data-media-url="{{ $resource->media->first()?->file_url ?? '' }}"
                   data-url="#">
            <div class="card__media">
              <img
                  src="{{ $resource->display_image_url ?? asset('assets/images/workshop-card.jpg') }}"
                  alt="{{ $resource->title }}"
                  class="card__image"
                  width="230"
                  height="177"
              />
              <div class="card__overlay">
                <div class="card__pill-row">
                  <span class="status-tag status-tag--solid-primary status-tag--clickable status-tag--extra-small">
                      {{ $resource->category?->name ?? 'Resource' }}
                  </span>
                </div>
                <button type="button" class="btn btn--white">View Now <span aria-hidden="true">&rarr;</span></button>
              </div>
            </div>
            <div class="card__body">
              <p class="card__title">{{ $resource->title }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </section>

    <!-- Daily Affirmation -->
    <section class="home__section" aria-labelledby="affirmation-heading">
      <div class="home__section-head">
        <h2 class="home__section-title" id="affirmation-heading">Daily Affirmation</h2>
      </div>
      <div class="home__affirmations-wrap">
        <div class="home__affirmations" id="affirmationsSlider" role="region" aria-label="Daily affirmation cards">
        <article class="card card--type-6 home__affirmation-card">
          <div class="card__header">
            <span class="card__badge status-tag status-tag--live-white status-tag--extra-small">
              <span class="status-tag__dot" aria-hidden="true"></span>
              Live
            </span>
            <div class="card__avatar">
              <img
                  src="assets/images/workshop-card.jpg"
                  alt="Rachel Giddings"
                  class="card__image"
                  width="56"
                  height="56"
              />
            </div>
          </div>
          <div class="card__content">
            <div class="card__head">
              <h3 class="card__title">Morning Affirmation</h3>
              <span class="card__time">
                <svg class="card__time-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0
                      18c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8zm.5-13H11v6l5.2
                      3.2.8-1.2-4.5-2.7V7z"/>
                </svg>
                7:00 AM - 8:45 AM
              </span>
            </div>
            <p class="card__author">Rachel Giddings</p>
            <p class="card__description">
              Introducing a 15-minute Morning Affirmation Session - a guided moment each morning for
              grounding and reflection with your Pathpal community.
            </p>
            <button
                type="button"
                class="btn btn--secondary-outline card__cta"
                id="updateCalendarBtn"
                aria-haspopup="dialog"
                aria-controls="morningAffirmationModal"
            >
                Update Calendar
            </button>
          </div>
        </article>
        <article class="card card--type-6 home__affirmation-card">
          <div class="card__header card__header--evening">
            <span class="card__badge status-tag status-tag--live-white status-tag--extra-small">
              <span class="status-tag__dot" aria-hidden="true"></span>
              Live
            </span>
            <div class="card__avatar">
              <img src="assets/images/workshop-card.jpg" alt="Jay Shetty" class="card__image" width="56" height="56" />
            </div>
          </div>
          <div class="card__content">
            <div class="card__head">
              <h3 class="card__title">Evening Affirmation</h3>
              <span class="card__time">
                <svg class="card__time-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0
                      18c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8zm.5-13H11v6l5.2
                      3.2.8-1.2-4.5-2.7V7z"/>
                </svg>
                6:30 PM - 8:15 PM
              </span>
            </div>
            <p class="card__author">Jay Shetty</p>
            <p class="card__description">
              Our new 15-minute Evening Affirmation Session provides a soothing, guided moment to
              wind down and connect with the Pathpal community at day's end.
            </p>
            <button type="button" class="btn btn--secondary-outline card__cta">Add to Calendar</button>
          </div>
        </article>
      </div>
        <div class="home__affirmations-scrollbar" id="affirmationsScrollbar" aria-hidden="true">
          <div class="home__affirmations-scrollbar-track" id="affirmationsScrollbarTrack">
            <div class="home__affirmations-scrollbar-thumb" id="affirmationsScrollbarThumb"></div>
          </div>
        </div>
      </div>
    </section>
@endsection

@section('modals')
    {{-- Profile Detail Modal --}}
    <div class="modal-overlay" id="profile-modal-overlay">
        <div class="modal-container">
            <div id="modal-content-area"></div>
        </div>
    </div>
@endsection
