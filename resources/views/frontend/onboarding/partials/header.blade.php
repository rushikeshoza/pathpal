
<div class="connection-profile__header">
    @php
        $steps = [
            1 => 'Getting to know you',
            2 => 'Type of Grief',
            3 => 'Bio & Photos',
            4 => 'Get Started'
        ];
    @endphp

    @foreach($steps as $number => $label)
        <p class="connection-profile__step
            {{ $currentStep > $number ? 'complete' : ($currentStep == $number ? 'in-progress' : '') }}">
            <span class="progress-wrapper">
                <span class="progress-value">{{ $number }}</span>
                <i class="icon-check-mark"></i>
            </span>
            {{ $label }}
        </p>
    @endforeach
</div>

<div id="js-alert-container">
    @if($errors->any() && isset($validationMessage))
    <div class="alert alert--error" id="js-validation-error">
        <div class="alert__icon">
            <i class="icon-close"></i>
        </div>
        <div class="alert__content">
            {{ $validationMessage }}
        </div>
        <button type="button" class="alert__close" onclick="this.parentElement.remove();">
            <i class="icon-Close"></i>
        </button>
    </div>
    @endif
</div>

<div class="connection-profile__logo">
    <picture>
        <source srcset="{{ asset('assets/images/logo-icon.svg') }}" type="image/svg">
        <img src="{{ asset('assets/images/logo-icon.svg') }}" alt="Pathpal" width="40" height="40">
    </picture>
    @if(isset($showSkip) && $showSkip)
        <a
            href="{{ route('frontend.onboarding.get.started') }}"
            class="btn btn--skip"
        >
            Skip<i class="icon-forward-arrow"></i>
        </a>
    @endif
</div>

@push('scripts')
    @vite(['resources/js/frontend/onboarding-alert.js'])
@endpush
