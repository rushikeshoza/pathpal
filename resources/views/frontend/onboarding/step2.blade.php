@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile.scss'])
@endpush

@section('title', 'Type of Grief')

@section('content')
<div class="kyc kyc--connection-profile">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        @include('frontend.onboarding.partials.logo')

        <div class="connection-profile">
            <div class="connection-profile__container">
                @include('frontend.onboarding.partials.header', [
                    'currentStep' => 2,
                    'validationMessage' => 'Please select the type of grief you have or are experiencing to continue.'
                ])

                <h1 class="connection-profile__title">
                    What type of grief have you experienced?
                </h1>
                <p class="connection-profile__description">
                    Your answer helps us match you with a community that shares your experience.
                </p>

                <form action="{{ route('frontend.onboarding.step2.store') }}" method="POST"
                    id="onboardingFormStep2">
                    @csrf

                    <div class="connection-profile__section">
                        <div id="griefInputs">
                            @php $oldGrief = old('grief', $profile->grief ?? []); @endphp
                            @foreach($oldGrief as $item)
                                <input type="hidden" name="grief[]" value="{{ $item }}">
                            @endforeach
                        </div>
                        <div class="connection-profile__options select-multi"
                            data-container="#griefInputs" data-name="grief[]">
                            @foreach([
                                'Widowed', 'Loss of Child', 'Death of a loved one', 'Miscarriage',
                                'Loss of health', 'Loss of safety (trauma)', 'Health diagnosis',
                                'Divorce/end of relationship', 'Loss of independence',
                                'Family related issue', 'Burn out', 'Caregiver', 'Loss of Pet', 'Other'
                            ] as $option)
                                <button type="button"
                                        class="btn btn--connection {{ in_array($option, $oldGrief) ? 'active' : '' }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="connection-profile__section">
                        <div class="connection-profile__section--toggle">
                            <span class="connection-profile__label">Show type of grief on my profile</span>
                            <label class="toggle">
                                <input type="hidden" name="show_grief" value="0">
                                <input type="checkbox" name="show_grief" value="1"
                                    {{ old('show_grief', $profile->show_grief ?? true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="connection-profile__footer">
                        <a href="{{ route('frontend.onboarding.step1') }}"
                           class="btn btn--primary btn--light btn--icon">
                            <i class="icon-back-arrow"></i> Go back
                        </a>
                        <button type="submit" id="continue" class="btn btn--primary btn--icon"
                                {{ empty($oldGrief) ? 'disabled' : '' }}>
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
