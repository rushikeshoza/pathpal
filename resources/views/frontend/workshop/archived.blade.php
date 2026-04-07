@extends('frontend.layouts.app')

@push('styles')
    @vite(['resources/scss/frontend/pages/home.scss'])
    @vite(['resources/scss/frontend/pages/workshops-archieved.scss'])
@endpush

@php
$title = trans('workshop.module_name_plural');
$webLabels = trans('workshop.labels');
@endphp

@section('title')
{{ trans('workshop.archived_workshops.title') }} - {{ $title }}
@endsection

@push('scripts')
  @vite(['resources/js/frontend/workshops-archived.js'])
@endpush

@section('content')
@section('main_classes', 'home home__main--workshops')

<div class="home__main-top">
    @include('frontend.workshop._search_input')
    <div class="home__workshops-heading">
        <button class="btn btn--back" onclick="window.history.back()">
            <i class="icon-return-back-arrow"></i>
            {{ trans('workshop.actions.back') }}
        </button>
        <h1 class="home__greeting-title">{{ trans('workshop.archived_workshops.title') }}</h1>
        <div class="home__workshops-heading-content">
            <p class="home__greeting-subtitle">
                {{ trans('workshop.archived_workshops.subtitle') }}
            </p>
            <div class="home__workshops-heading-buttons">
                <div class="home__filter-workshops-wrap">
                    <button type="button" class="btn btn--secondary-outline">
                        {{ trans('workshop.actions.filter_workshops') }}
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
        <button type="button" class="btn btn--disabled">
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

<div id="inline-toast-container">
    @include('frontend.partials.message')
</div>

<div id="archived-workshops-container" data-api-url="{{ route('frontend.workshops.archived-list') }}">
    <!-- Dynamic content will be loaded here -->
</div>

<div class="home__loading" id="workshops-loading"
    style="display: none; text-align: center; padding: 40px; width: 100%;">
    <span class="spinner-border text-primary" role="status"></span>
    <p>{{ trans('workshop.messages.loading_workshops') }}</p>
</div>

{{-- Empty State --}}
@include('frontend.workshop._empty_state', [
    'id' => 'archived-empty-state',
    'defaultMessage' => trans('workshop.messages.no_archived_workshops'),
    'filterMessage' => trans('workshop.messages.no_workshops_found_with_filters'),
    'searchMessage' => trans('workshop.messages.no_workshops_found_with_search'),
    'hideNotifyBtn' => true,
])

@if(isset($showReview) && $showReview && isset($workshop))
    <x-workshop-review-popup :workshop="$workshop" source="archived" />
@endif

@endsection
