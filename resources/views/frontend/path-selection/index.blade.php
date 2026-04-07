@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/path-selection.scss'])
@endpush

@section('title', 'Path Selection')

@section('content')
<div class="kyc kyc--path-selection">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form" style="position: relative;">
        <div class="kyc__logo">
            <a href="{{ route('frontend.home') }}" class="kyc__logo-link">
                <picture>
                    <source srcset="{{ asset('assets/images/logo-dark.svg') }}" type="image/svg">
                    <img src="{{ asset('assets/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
                </picture>
            </a>
        </div>

        <div class="path-selection">
            @include('frontend.partials.message', ['auto_dismiss' => true])
            <h1 class="path-selection__title">
                Your path begins wherever you choose.
            </h1>
            <p class="path-selection__description">
                Explore your community or browse workshops, we're here either way.
            </p>
            <div class="path-selection__cards-wrap">
                <section class="path-selection__cards" id="pathSelectionSlider" aria-label="Path selection cards">
                    <article class="card path-selection__card">
                        <div class="card__media">
                            <picture>
                                <source srcset="{{ asset('assets/images/meaningful.jpg') }}" type="image/jpg">
                                <img
                                    src="{{ asset('assets/images/meaningful.jpg') }}"
                                    alt="Make Meaningful Connections"
                                    class="card__image"
                                >
                            </picture>
                        </div>
                        <div class="card__overlay">
                            <div class="card__pill-row">
                                <span
                                    class="status-tag status-tag--solid-primary status-tag--clickable
                                        status-tag--extra-small"
                                >
                                    Community
                                </span>
                            </div>
                            <div class="card__content">
                                <h3 class="card__title">Make Meaningful Connections</h3>
                                <a href="{{ route('frontend.onboarding.step1') }}" class="btn btn--white"
                                    style="text-decoration: none; text-align: center;">Start my Search</a>
                            </div>
                        </div>
                    </article>

                    <article class="card path-selection__card">
                        <div class="card__media">
                            <picture>
                                <source srcset="{{ asset('assets/images/expert.jpg') }}" type="image/jpg">
                                <img src="{{ asset('assets/images/expert.jpg') }}" alt="Expert-Led Support"
                                    class="card__image">
                            </picture>
                        </div>
                        <div class="card__overlay">
                            <div class="card__pill-row">
                                <span class="status-tag status-tag--solid-primary status-tag--clickable
                                    status-tag--extra-small">Workshops</span>
                            </div>
                            <div class="card__content">
                                <h3 class="card__title">Expert-Led Support</h3>
                                <a href="{{ route('frontend.workshops.index') }}" class="btn btn--white"
                                    style="text-decoration: none; text-align: center;">Explore Workshops</a>
                            </div>
                        </div>
                    </article>

                <div class="path-selection__scrollbar" id="pathSelectionScrollbar" aria-hidden="true">
                    <div class="path-selection__scrollbar-track" id="pathSelectionScrollbarTrack">
                        <div class="path-selection__scrollbar-thumb" id="pathSelectionScrollbarThumb"></div>
                    </div>
                </div>
            </div>

            <article class="card card--type-7">
                <div class="card__pill-row">
                    <span class="status-tag status-tag--solid-primary status-tag--clickable
                        status-tag--extra-small">My Wellness Centre</span>
                </div>
                <div class="card__text">
                    <h3 class="card__title">Explore Pathpal to discover what feels supportive today</h3>
                    <a href="{{ route('frontend.home') }}"
                       class="btn btn--secondary-outline card__cta"
                       style="text-decoration: none; display: inline-flex; align-items: center;
                              justify-content: center;">
                        Explore Now
                    </a>
                </div>
            </article>
        </div>
    </main>
</div>
@endsection
