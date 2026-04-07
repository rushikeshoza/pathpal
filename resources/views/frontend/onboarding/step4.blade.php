@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile.scss'])
@endpush

@section('title', 'Ready to make meaningful connection')

@section('content')
<div class="kyc kyc--connection-profile">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        @include('frontend.onboarding.partials.logo')

        <div class="connection-profile">
            <div class="connection-profile__container">
                @include('frontend.onboarding.partials.header', [
                    'currentStep' => 4,
                    'validationMessage' => trans('onboarding.get_started.validation.required')
                ])
                @include('frontend.partials.message', ['auto_dismiss' => true])
                <form
                    action="{{ route('frontend.onboarding.get.started.store') }}"
                    method="POST"
                    id="onboardingFormStep4"
                >
                    @csrf
                    @php
                        $selectedSexuality = old('sexuality', $profile->sexuality ?? '');
                        $selectedGenderPreference = old(
                            'gender_preference',
                            $profile->gender_preference ?? ''
                        );
                        $selectedRelationshipType = old(
                            'relationship_type',
                            $profile->relationship_type ?? ''
                        );
                    @endphp
                    <div class="connection-start">
                        <div class="connection-start__container">
                            <header class="connection-start__header">
                                <h1 class="connection-start__title">Ready to make meaningful connection.</h1>
                                <p class="connection-start__description">Tell us what you’re looking for.</p>
                            </header>

                            <div class="connection-start__statement">
                                <p class="connection-start__text">
                                    I identify as
                                    <select
                                        class="connection-start__pill"
                                        name="sexuality"
                                        id="sexualitySelect"
                                    >
                                        <option
                                            value=""
                                            {{ !$selectedSexuality ? 'selected' : '' }}
                                        >
                                            sexuality
                                        </option>
                                        @foreach($sexualities as $sexuality)
                                            <option
                                                value="{{ $sexuality->value }}"
                                                {{ $selectedSexuality == $sexuality->value ? 'selected' : '' }}
                                            >
                                                {{ ucfirst($sexuality->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    and I’m hoping to connect with
                                    <select
                                        class="connection-start__pill"
                                        name="gender_preference"
                                        id="genderPreferenceSelect"
                                    >
                                        <option
                                            value=""
                                            {{ !$selectedGenderPreference ? 'selected' : '' }}
                                        >
                                            Gender
                                        </option>
                                        @foreach($genderPreferences as $gender)
                                            <option value="{{ $gender->value }}"
                                                {{ $selectedGenderPreference == $gender->value ? 'selected' : '' }}>
                                                {{ ucfirst($gender->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    for
                                    <select
                                        class="connection-start__pill"
                                        name="relationship_type"
                                        id="relationshipTypeSelect"
                                    >
                                        <option
                                            value=""
                                            {{ !$selectedRelationshipType ? 'selected' : '' }}
                                        >
                                            Relationship type
                                        </option>
                                        @foreach($relationshipTypes as $type)
                                            <option value="{{ $type->value }}"
                                                {{ $selectedRelationshipType == $type->value ? 'selected' : '' }}>
                                                {{ ucfirst($type->value) }}
                                            </option>
                                        @endforeach
                                    </select> .
                                </p>
                            </div>

                            <div class="connection-profile__section">
                                <div class="connection-profile__section--toggle">
                                    <span class="connection-profile__label">Show sexuality on my profile</span>
                                    <label class="toggle">
                                        <input type="hidden" name="show_sexuality" value="0">
                                        <input type="checkbox" name="show_sexuality" value="1"
                                            {{ old('show_sexuality', $profile->show_sexuality ?? true)
                                            ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="connection-profile__footer">
                        <a href="{{ route('frontend.onboarding.profile.photos') }}"
                            class="btn btn--primary btn--light btn--icon">
                            <i class="icon-back-arrow"></i> Go back
                        </a>
                        <button type="submit" id="continue-btn" class="btn btn--primary btn--icon">
                            Continue<i class="icon-forward-arrow"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    window.onboardingTranslations = {
        required: @json(trans('onboarding.get_started.validation.required'))
    };
</script>
@endpush
