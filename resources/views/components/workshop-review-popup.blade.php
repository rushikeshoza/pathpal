@props(['workshop', 'source' => 'other', 'returnUrl' => null])
@push('styles')
    @vite(['resources/scss/frontend/pages/workshop-review-popup.scss', 'resources/scss/frontend/components/btn.scss'])
@endpush
@push('scripts')
    @vite(['resources/js/frontend/workshop-review.js'])
@endpush
@php
    // Should the popup be visible on load?
    $forceShow = request()->query('show_review') == '1';
    $workshopId = $workshop['id'] ?? ($workshop->id ?? null);
    $workshopTitle = $workshop['title'] ?? ($workshop->title ?? 'Workshop');
@endphp

<div id="workshopReviewOverlay"
     class="workshop-review-overlay"
     style="{{ $forceShow ? 'display: flex;' : 'display: none;' }}"
     data-is-logged-in="{{ Auth::check() ? '1' : '0' }}"
     data-from-email-flow="{{ $forceShow ? '1' : '0' }}"
     data-workshop-uuid="{{ $workshop['uuid'] ?? ($workshop->uuid ?? '') }}"
     data-redirect-listing="{{ route('frontend.workshops.index') }}"
     data-redirect-login="{{ route('frontend.login') }}"
     data-source="{{ $source }}">

    <div class="workshop-review-modal" role="dialog" aria-modal="true" aria-labelledby="workshop-review-title" aria-describedby="workshop-review-subtitle">
        <form id="workshopReviewForm" action="{{ route('frontend.workshops.review') }}" method="POST">
            @csrf
            <input type="hidden" name="workshop_uuid" value="{{ $workshop['uuid'] ?? ($workshop->uuid ?? '') }}">
            <input type="hidden" name="source_screen" value="{{ $source }}">
            <input type="hidden" name="redirect_to" value="{{ $returnUrl }}">
            <input type="hidden" name="enjoyed" id="is_enjoyed_input" value="">

            <div class="workshop-review-modal__body">
                <h2 class="workshop-review-modal__title" id="workshop-review-title">Workshop Review</h2>
                <p class="workshop-review-modal__subtitle" id="workshop-review-subtitle">{{ $workshopTitle }}</p>

                <div class="workshop-review-modal__enjoy">
                    <span class="workshop-review-modal__enjoy-text">Did you enjoy this workshop</span>
                    <div class="workshop-review-modal__enjoy-icons">
                        <button type="button" class="workshop-review-modal__thumb" data-value="1" aria-label="Thumbs up" aria-pressed="false">
                            <i class="icon-thumbs-up"></i>
                        </button>
                        <button type="button" class="workshop-review-modal__thumb" data-value="0" aria-label="Thumbs down" aria-pressed="false">
                            <i class="icon-thumbs-down"></i>
                        </button>
                    </div>
                </div>

                <div class="workshop-review-modal__ratings">
                    <div class="workshop-review-modal__rating">
                        <span class="workshop-review-modal__rating-label" id="workshop-review-coach-label">Coach</span>
                        <div class="workshop-review-modal__stars" role="radiogroup" aria-labelledby="workshop-review-coach-label">
                            @for($i=5; $i>=1; $i--)
                                <input type="radio" id="workshop-review-coach-{{ $i }}" name="coach_rating" value="{{ $i }}" style="display:none" required />
                                <label for="workshop-review-coach-{{ $i }}" title="{{ $i }} stars">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <div class="workshop-review-modal__rating">
                        <span class="workshop-review-modal__rating-label" id="workshop-review-stream-label">Stream Quality</span>
                        <div class="workshop-review-modal__stars" role="radiogroup" aria-labelledby="workshop-review-stream-label">
                            @for($i=5; $i>=1; $i--)
                                <input type="radio" id="workshop-review-stream-{{ $i }}" name="stream_quality" value="{{ $i }}" style="display:none" required />
                                <label for="workshop-review-stream-{{ $i }}" title="{{ $i }} stars">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </label>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="workshop-review-modal__actions">
                    <button type="button" class="btn btn--light workshop-review-modal__btn workshop-review-modal__btn--cancel" id="cancelReviewBtn">Cancel</button>
                    <button type="submit" class="btn btn--primary workshop-review-modal__btn workshop-review-modal__btn--submit" id="submitReviewBtn" disabled>
                        Submit
                        <svg class="workshop-review-modal__arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>