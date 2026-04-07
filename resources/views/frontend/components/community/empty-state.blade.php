@props([
    'title' => 'There are no Profiles',
    'subtitle' => 'No profiles match your preferences right now — try adjusting your filters or check back soon.',
    'buttonText' => 'Filter Preferences',
    'buttonLink' => route('frontend.profile.index')
])

<article class="card card--type-5" aria-label="{{ $title }}">
    <div class="card__text">
        <h3 class="card__title">{{ $title }}</h3>
        <p class="card__subtitle">
            {{ $subtitle }}
        </p>
        <a href="{{ $buttonLink }}" class="btn btn--secondary card__cta">
            {{ $buttonText }}
        </a>
    </div>
</article>
