@extends('frontend.layouts.app')

@push('styles')
    @vite(['resources/scss/frontend/pages/workshops.scss'])
    @vite(['resources/scss/frontend/pages/home.scss'])
@endpush

@php
$title = trans('workshop.module_name_plural');
$bookingStatuses = \App\Enums\WorkshopBookingStatusEnum::cases();
$webLabels = trans('workshop.labels');
@endphp
@section('title')
{{ $title }}
@endsection

@section('content')
@section('main_classes', 'home home__main--workshops')
<div class="home__main-top">
  @include('frontend.workshop._search_input')
  <div class="home__workshops-heading">
    <h1 class="home__greeting-title">{{ $title }}</h1>
    <div class="home__workshops-heading-content">
      <p class="home__greeting-subtitle">{{ $webLabels['sub_title'] }}</p>
      <div class="home__workshops-heading-buttons">
        <button type="button" class="btn {{ $hasArchivedWorkshops ? 'btn--secondary-outline' : 'btn--disabled' }}" 
          @if($hasArchivedWorkshops) onclick="location.href='{{ route('frontend.workshops.archived-index') }}'" @endif>
          {{ trans('workshop.actions.archived_workshops') }}
        </button>
        <div class="home__filter-workshops-wrap">
          <button type="button" class="btn btn--secondary-outline">
            {{trans('workshop.actions.filter_workshops')}}
          </button>
          @include('frontend.workshop._filter_menu')
        </div>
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
    <div class="home__filter-workshops-wrap">
      <button type="button" class="btn btn--secondary-outline">
        <i class="icon-Filter"></i>
      </button>
      @include('frontend.workshop._filter_menu')
    </div>
  </div>
</div>

<div id="workshops-container">
  <div id="inline-toast-container">
      @include('frontend.partials.message')
    </div>
  <!-- Dynamic content will be loaded here -->
  <div class="home__loading" id="workshops-loading" style="display: none; text-align: center; padding: 20px;">
    <span class="spinner-border text-primary" role="status"></span>
    <p>Loading workshops...</p>
  </div>
</div>

{{-- Workshop Card Template --}}
<template id="workshop-card-template">
  <article class="card card--type-8">
    <div class="card__media">
      <img src="" alt="Pathpal Workshop" class="card__image" width="360" height="450" />
      <span class="card__badge status-tag status-tag--live-white status-tag--extra-small workshop-live-badge"
        style="display: none;">
        <span class="status-tag__dot" aria-hidden="true"></span>
        Live
      </span>
    </div>
    <div class="card__body">
      <div class="card__slot"><i class="icon-Clock"></i> <span class="workshop-time"></span></div>
      <h3 class="card__title"></h3>
      <p class="card__author"></p>
      <div class="card__actions-row">
        <div class="card__actions-row-left">
          <button type="button" class="btn btn--secondary workshop-book-btn">{{ trans('workshop.actions.book_now')
            }}</button>
          <button type="button" class="btn btn--secondary workshop-join-btn" style="display: none;">{{
            trans('workshop.actions.join_now') }}</button>
          <button type="button" class="btn btn--secondary-outline">{{ trans('workshop.actions.view') }}</button>
        </div>
        <div class="card__actions-row-right">
          <button type="button"
            class="status-tag status-tag--solid-active status-tag--clickable
            status-tag--extra-small workshop-booked-tag"
            style="display: none;">
            {{trans('workshop.labels.booked')}} <i class="icon-check-mark" aria-hidden="true"></i>
          </button>
          <button type="button"
            class="status-tag status-tag--solid-active status-tag--clickable
            status-tag--extra-small workshop-full-tag"
            style="display: none;">
            {{trans('workshop.labels.class_full')}}
          </button>
        </div>
      </div>
    </div>
  </article>
</template>

{{-- View All Card Template --}}
<template id="workshop-view-all-template">
  @include('frontend.workshop._view_all_card')
</template>

{{-- Date Section Template --}}
<template id="workshop-date-section-template">
  <section class="home__section">
    <div class="home__section-head">
      <h2 class="home__section-title"></h2>
    </div>
    <div class="home__scroll-wrap">
      <div class="home__scroll home__scroll--workshops"></div>
      <div class="home__scrollbar" aria-hidden="true">
        <div class="home__scrollbar-track">
          <div class="home__scrollbar-thumb"></div>
        </div>
      </div>
    </div>
  </section>
</template>

@include('frontend.workshop._empty_state', [
'defaultMessage' => trans('workshop.messages.no_workshops_found'),
'filterMessage' => trans('workshop.messages.no_workshops_found_with_filters'),
'searchMessage' => trans('workshop.messages.no_workshops_found_with_search'),
])
@endsection
