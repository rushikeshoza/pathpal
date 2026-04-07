@if(!empty($groups))
    <section class="home__section" aria-labelledby="archived-heading">
        @foreach($groups as $group)
            <div class="home__section-head">
                <h2 class="home__section-title">{{ $group['category']['name'] ?? 'Uncategorized' }}</h2>
            </div>
            @if(empty($group['is_dedicated']))
                <div class="home__scroll-wrap">
            @endif
                <div class="home__scroll home__scroll--workshops category-items-container {{ !empty($group['is_dedicated']) ? 'vertical-layout' : '' }}" data-category-id="{{ $group['category']['id'] ?? '' }}" data-page="1">
                    @include('frontend.workshop.partials.archived_workshop_cards', [
                        'items' => $group['items'],
                        'show_book_more' => !$group['has_more']
                    ])

                    @if(empty($group['is_dedicated']) && $group['has_more'])
                        @include('frontend.workshop._view_all_card', [
                            'viewUrl' => route('frontend.workshops.archived-index', ['category_id' => $group['category']['id']]),
                            'viewText' => 'More To Your Saved Library'
                        ])
                    @endif
                </div>
                @if(empty($group['is_dedicated']))
                    <div class="home__scrollbar" aria-hidden="true">
                        <div class="home__scrollbar-track">
                            <div class="home__scrollbar-thumb"></div>
                        </div>
                    </div>
                @endif
            @if(empty($group['is_dedicated']))
                </div>
            @endif
        @endforeach
    </section>
@endif
