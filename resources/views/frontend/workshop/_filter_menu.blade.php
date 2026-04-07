@php
$webLabels = trans('workshop.labels');
// $categories and $coaches should be passed from the controller
@endphp

<div class="home__filter-workshops-menu">
  <div class="home__filter-workshops-menu-inner">
    <div class="home__filter-workshops-section">
      <h3 class="home__filter-workshops-heading">{{ $webLabels['workshop_filter'] }}</h3>
      <ul class="home__filter-workshops-list" role="list" data-filter-group="category">
        <li class="home__filter-workshops-item">
          <button type="button" class="home__filter-workshops-link home__filter-workshops-link--selected"
            data-filter-value="">
            {{ trans('workshop.actions.view_all') }}
            <i class="icon-check-mark" aria-hidden="true"></i>
          </button>
        </li>
        @foreach($categories as $category)
        <li class="home__filter-workshops-item">
          <button type="button" class="home__filter-workshops-link" data-filter-value="{{ $category->id }}">
            {{ $category->name }}
          </button>
        </li>
        @endforeach
      </ul>
    </div>
    <div class="home__filter-workshops-divider"></div>
    <div class="home__filter-workshops-section">
      <h3 class="home__filter-workshops-heading">{{ $webLabels['our_professionals'] }}</h3>
      <ul class="home__filter-workshops-list" role="list" data-filter-group="coach">
        <li class="home__filter-workshops-item">
          <button type="button" class="home__filter-workshops-link home__filter-workshops-link--selected"
            data-filter-value="">
            {{ trans('workshop.actions.view_all') }}
            <i class="icon-check-mark" aria-hidden="true"></i>
          </button>
        </li>
        @foreach($coaches as $coach)
        <li class="home__filter-workshops-item">
          <button type="button" class="home__filter-workshops-link" data-filter-value="{{ $coach->id }}">
            {{ $coach->coach_name }}
          </button>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
</div>
