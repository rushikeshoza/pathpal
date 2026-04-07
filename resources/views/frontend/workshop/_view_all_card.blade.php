{{-- resources/views/frontend/workshop/_view_all_card.blade.php --}}
<article class="card card--type-8">
    <div class="card__newadd" @if(isset($viewUrl)) onclick="location.href='{{ $viewUrl }}'" style="cursor: pointer;" @endif>
        <a href="{{ $viewUrl ?? '#' }}">
            <span class="card__newadd-text">{{ $viewText ?? ($webLabels['more_workshops'] ?? trans('workshop.labels.more_workshops')) }}</span>
            <button type="button" class="view-all-btn btn btn--secondary-outline">+ {{ trans('workshop.actions.view_all') }}</button>
        </a>
    </div>
</article>
