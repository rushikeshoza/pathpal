@php
    $isUpcoming = $workshop->start_time && $workshop->start_time->gt(\Carbon\Carbon::now());
@endphp

@if (!$isUpcoming)
    {{ '-' }}
@else
    @can($permissionSlugs['workshops']['toggle-feature'])
        <form method="POST" action="{{ route('admin.workshops.toggle-feature', $workshop->id) }}">
            @csrf
            <button
                type="submit"
                class="btn btn-sm {{ $workshop->is_featured ? 'btn-success' : 'btn-outline-secondary' }}"
            >
                {{ $workshop->is_featured ? trans('workshop.actions.unfeature') : trans('workshop.actions.feature') }}
            </button>
        </form>
    @else
        <span class="badge {{ $workshop->is_featured ? 'bg-success' : 'bg-secondary' }}">
            {{ $workshop->is_featured ? trans('workshop.actions.unfeature') : trans('workshop.actions.feature') }}
        </span>
    @endcan
@endif
