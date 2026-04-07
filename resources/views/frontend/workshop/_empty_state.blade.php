<section class="home__section empty-state-section" id="{{ $id ?? 'workshops-empty' }}"
  style="{{ $style ?? 'display: none;' }}" data-default-message="{{ $defaultMessage ?? '' }}"
  data-filter-message="{{ $filterMessage ?? '' }}" data-search-message="{{ $searchMessage ?? '' }}">
  <article class="card card--type-5" aria-label="No workshops found">
    <div class="card__text">
      <h3 class="card__title">{{ trans('workshop.labels.no_workshops_found_title') }}</h3>
      <p class="card__subtitle">
        {{ $defaultMessage ?? '' }}
      </p>
      @if(empty($hideNotifyBtn))
      <button type="button" id="notify-me-btn" class="btn btn--secondary card__cta"
        data-url="{{ route('frontend.workshops.notify-me') }}"
        data-error="{{ __('workshop.messages.alert_registration_failed') }}">
        {{ trans('workshop.actions.notify_me') }}
      </button>
      @endif
    </div>
  </article>
</section>
