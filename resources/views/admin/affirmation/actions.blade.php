@canany([
    $permissionSlugs['affirmations']['update'],
    $permissionSlugs['affirmations']['view'],
    $permissionSlugs['affirmation-slots']['list'],
    $permissionSlugs['affirmation-slots']['create'],
])
<div class="d-flex align-items-center gap-1 flex-wrap">
    @can($permissionSlugs['affirmation-slots']['create'])
        <a
            class="btn btn-sm btn-gray-800"
            href="{{ route('admin.affirmation-slots.generate', ['type' => $canonicalType]) }}"
            title="{{ trans('affirmationSlot.generate_title') }}"
        >
            <i class="bi bi-calendar-week"></i>
        </a>
    @endcan
    @can($permissionSlugs['affirmation-slots']['list'])
        <a
            class="btn btn-sm btn-secondary"
            href="{{ route('admin.affirmation-slots.index', ['affirmation_type' => $canonicalType]) }}"
            title="{{ trans('affirmation.manage_slots') }}"
        >
            <i class="bi bi-collection"></i>
        </a>
    @endcan
    <div class="dropdown">
        <button
            class="btn btn-primary btn-sm dropdown-toggle"
            type="button"
            id="affirmationActionsDropdown{{ $canonicalType }}"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="affirmationActionsDropdown{{ $canonicalType }}">
            @can($permissionSlugs['affirmations']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.affirmations.edit', ['type' => $canonicalType]) }}">
                        {{ trans('common.edit_action') }}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['affirmations']['view'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.affirmations.view', ['type' => $canonicalType]) }}">
                        {{ trans('common.view_action') }}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>
@else
    {{ '-' }}
@endcanany
