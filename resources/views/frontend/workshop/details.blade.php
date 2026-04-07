@extends('frontend.layouts.app')

@push('styles')
  @vite(['resources/scss/frontend/pages/workshops-details.scss'])
  @vite(['resources/scss/frontend/pages/home.scss'])
@endpush

@php
  $title = trans('workshop.module_name_plural');
  $webLabels = trans('workshop.labels');
  $credits = (int)($workshop['free_workshop_credits'] ?? 0);
  $isFree = $credits > 0;
  $showPrice = !($workshop['is_booked'] || $workshop['is_full'] || $workshop['can_join'] || $isFree);
  $bookText = $isFree ? 'Book Free Workshop' : trans('workshop.actions.book_now');
@endphp
@section('title')
  {{ $workshop['title'] }}
@endsection

@section('content')
@section('main_classes', 'home home__main--workshops-details')

<div id="workshop-detail-container">
  <div class="home__main-top">
    <form action="{{ route('frontend.workshops.index') }}" method="GET" style="width: 100%;">
      @include('frontend.workshop._search_input')
    </form>
    <div class="home__workshops-heading">
      <button class="btn btn--back" onclick="location.href='{{ route('frontend.workshops.index') }}'">
        <i class="icon-return-back-arrow"></i>
        {{ trans('workshop.actions.back') }}
      </button>
      @if($workshop['is_booked'] && !$workshop['can_join'])
      <button type="button" class="status-tag status-tag--solid-active status-tag--clickable status-tag--extra-small">
        {{ $webLabels['booked'] }} <i class="icon-check-mark" aria-hidden="true"></i>
      </button>
      @endif
      @if($workshop['is_full'])
      <button type="button" class="status-tag status-tag--solid-active status-tag--clickable status-tag--extra-small">
        {{ $webLabels['class_full'] }}
      </button>
      @endif
      <h1 class="home__greeting-title">{{$workshop['title']}}</h1>
      <div class="home__workshops-heading-content">
        <div class="home__workshops-heading-content-left">
          <p class="home__workshops-heading-content-left-content">
            <i class="icon-small-calender"></i>
            <span class="local-date" data-utc="{{ \Carbon\Carbon::parse($workshop['start_time'])->toIso8601String() }}">
            </span>
          </p>
          <p class="home__workshops-heading-content-left-content">
            <i class="icon-Clock"></i>
            <span class="local-time" data-start="{{ \Carbon\Carbon::parse($workshop['start_time'])->toIso8601String() }}" data-end="{{ \Carbon\Carbon::parse($workshop['end_time'])->toIso8601String() }}">
            </span>
          </p>
        </div>
        <div class="home__workshops-heading-buttons">
          <button type="button" class="btn {{ $hasArchivedWorkshops ? 'btn--secondary-outline' : 'btn--disabled' }}"
            @if($hasArchivedWorkshops) onclick="location.href='{{ route('frontend.workshops.archived-index') }}'" @endif>
            {{ trans('workshop.actions.archived_workshops')}}
          </button>
        </div>
      </div>
    </div>
  </div>

<div class="home__filter-btns" role="group" aria-label="Filter options">
  <x-frontend::mobile-sidebar />
  <div class="home__workshops-heading-buttons home__workshops-heading-buttons--mobile">
    <button type="button" class="btn {{ $hasArchivedWorkshops ? 'btn--secondary-outline' : 'btn--disabled' }}"
      @if($hasArchivedWorkshops) onclick="location.href='{{ route('frontend.workshops.archived-index') }}'" @endif>
      <i class="icon-Archives"></i>
    </button>
  </div>
</div>

  <div class="card session-card">
    <div id="inline-toast-container">
      @include('frontend.partials.message')
    </div>
    <div class="session-card__header">
      <h2 class="session-card__name">{{ $workshop['coach']['coach_name'] ?? 'Coach'
        }}</h2>
      <span class="session-card__time">⏰ {{ $workshop['duration_minutes'] ?? 60 }} min | 🎓 {{
        $workshop['category_name']
        ?? 'Workshop' }}</span>
    </div>
    <div class="session-card__content">
      {!! $workshop['description'] !!}
    </div>
    <div class="session-card__actions">
      @if($showPrice)
      <span class="session-card__price">${{ $workshop['workshop_fee'] }} USD</span>
      @endif

      @if(!$workshop['is_booked'] && !$workshop['is_full'])
      @if($isFree)
      <form action="{{ route('frontend.workshops.book-free', $workshop['uuid']) }}" method="POST" onsubmit="const btn=this.querySelector('button'); btn.disabled=true; btn.innerText='Processing...';">
        @csrf
        <button type="submit" class="btn btn--secondary">{{ $bookText }}</button>
      </form>
      @else
      <form action="{{ route('frontend.stripe.checkout.workshop', $workshop['uuid']) }}" method="POST" onsubmit="const btn=this.querySelector('button'); btn.disabled=true; btn.innerText='Processing...';">
        @csrf
        <button type="submit" class="btn btn--secondary">{{ $bookText }}</button>
      </form>
      @endif
      @elseif($workshop['can_join'])
      <button type="button" class="btn btn--secondary" onclick="this.disabled=true; this.innerText='Processing...'; location.href='{{ route('frontend.workshops.join', $workshop['uuid']) }}?return_url={{ urlencode(url()->current()) }}'">{{trans('workshop.actions.join_now')}}</button>
      @endif
    </div>
  </div>

  @if(isset($workshop['coach']))
  <div class="card card--type-10">
    <div class="card__image">
      <img
        src="{{ $workshop['coach']['coach_profile_image'] ?? Vite::asset('resources/images/workshop-details.jpg') }}"
        alt="{{ $workshop['coach']['coach_name'] }}" />
    </div>
    <div class="card__body">
      <h3 class="card__title">About {{ $workshop['coach']['coach_name'] }}</h3>
      <div class="card__description">
        <p>{!! $workshop['coach']['bio'] ?? 'No bio available.' !!}</p>
        @if(!empty($workshop['coach']['speciality_names']))
        <p>Specialties: {{ $workshop['coach']['speciality_names'] }}</p>
        @endif
      </div>
    </div>
  </div>
  @endif
  @if(isset($showReview) && $showReview)
    <x-workshop-review-popup :workshop="$workshop" source="details" />
  @endif
</div>
@endsection
