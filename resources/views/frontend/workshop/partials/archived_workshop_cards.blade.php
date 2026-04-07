@foreach($items as $workshop)
    <article class="card card--type-8" style="cursor: pointer;" onclick="location.href='{{ $workshop['detail_url'] }}'">
        <div class="card__media">
            <img src="{{ $workshop['workshop_image'] ?? Vite::asset('resources/images/workshop-card.jpg') }}" alt="{{ $workshop['title'] }}" class="card__image" />
        </div>
        <div class="card__body">
            <div class="card__slot">
                <i class="icon-Clock"></i> <span class="workshop-time">
                {{ \Carbon\Carbon::parse($workshop['start_time'])->format('D, M j, Y | g:i A') }}
                </span>
            </div>
            <h3 class="card__title">{{ $workshop['title'] }}</h3>
            <p class="card__author">{{ $workshop['coach']['coach_name'] ?? 'Coach' }}</p>
            <div class="card__actions-row">
                <button type="button" class="btn btn--secondary-outline" onclick="event.stopPropagation(); window.{{ !empty($workshop['video_url']) ? "open('{$workshop['video_url']}')" : "location.href='{$workshop['detail_url']}'"  }}">
                    {{ trans('workshop.actions.view') }}
                </button>
                <div class="workshop-review-modal__ratings">
                    <div class="workshop-review-modal__rating">
                        <div class="workshop-review-modal__stars" role="group" aria-label="Stream quality rating">
                            @for($i=5; $i>=1; $i--)
                                @php
                                    $isChecked = !empty($workshop['is_reviewed_by_user']) && ($workshop['user_coach_rating'] == $i);
                                @endphp
                                <input type="radio" id="stream-{{ $i }}-{{ $workshop['id'] }}" name="stream-rating-{{ $workshop['id'] }}" value="{{ $i }}" {{ !empty($workshop['is_reviewed_by_user']) ? 'disabled' : '' }} {{ $isChecked ? 'checked' : '' }} />
                                <label for="stream-{{ $i }}-{{ $workshop['id'] }}" title="{{ $i == 1 ? '1 star' : $i . ' stars' }}">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                    </svg>
                                </label>
                            @endfor
                        </div>
                        <span class="workshop-review-modal__rating-label"
                            @if(empty($workshop['is_reviewed_by_user']))
                                onclick="event.stopPropagation(); window.location.href='{{ route('frontend.workshops.archived-index', ['show_review' => 1, 'workshop_uuid' => $workshop['uuid']]) }}'"
                                style="cursor: pointer;"
                            @endif>
                            {{ empty($workshop['is_reviewed_by_user']) ? 'Rate Now' : number_format($workshop['user_coach_rating'], 1) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </article>
@endforeach

@if(isset($show_book_more) && $show_book_more)
    <article class="card card--type-8">
        <div class="card__newadd">
            <a href="{{ route('frontend.workshops.index') }}">
                <span class="card__newadd-icon">+</span>
                <span class="card__newadd-text">Book more workshops like this</span>
            </a>
        </div>
    </article>
@endif
