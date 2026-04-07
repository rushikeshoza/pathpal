@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile.scss'])
@endpush

@section('title', 'Bio')

@section('content')
<div class="kyc kyc--connection-profile">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        @include('frontend.onboarding.partials.logo')

        <div class="connection-profile">
            <div class="connection-profile__container">
                @include('frontend.onboarding.partials.header', ['currentStep' => 3, 'showSkip' => true])

                <h1 class="connection-profile__title">
                    We’d love to know more about you.
                </h1>
                <p class="connection-profile__description">
                    It’s been really nice getting to know you :)
                </p>

                <form action="{{ route('frontend.onboarding.step3.store') }}" method="POST"
                    id="onboardingFormStep3" class="connection-profile__form">
                    @csrf
                    <div class="field">
                        <label for="bio_headline">Profile headline</label>
                        <input type="text" name="bio_headline" id="bio_headline"
                            value="{{ old('bio_headline', $profile->bio_headline ?? '') }}"
                            placeholder="One line that represents you" maxlength="125">
                        @error('bio_headline') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="bio">Profile paragraph</label>
                        <textarea name="bio" id="bio" placeholder="Say something about yourself"
                            rows="1" maxlength="125">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        @error('bio') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="morning_motivation">What get’s you up in the morning?</label>
                        <input type="text" name="morning_motivation" id="morning_motivation"
                            value="{{ old('morning_motivation', $profile->morning_motivation ?? '') }}"
                            placeholder="I get up for..." maxlength="125">
                        @error('morning_motivation') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="future_plans">Share some of your future plans</label>
                        <input type="text" name="future_plans" id="future_plans"
                            value="{{ old('future_plans', $profile->future_plans ?? '') }}"
                            placeholder="I plan on..." maxlength="125">
                        @error('future_plans') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="connection-profile__footer">
                        <a
                            href="{{ route('frontend.onboarding.step2') }}"
                            class="btn btn--primary btn--light btn--icon"
                        >
                            <i class="icon-back-arrow"></i>
                            Go back
                        </a>
                        <button type="submit" class="btn btn--primary btn--icon">
                            Continue
                            <i class="icon-forward-arrow"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@push('scripts')
    @vite(['resources/js/frontend/onboarding-scroll.js'])
@endpush
@endsection
