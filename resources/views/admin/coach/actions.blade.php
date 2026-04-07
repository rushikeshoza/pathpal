@canany([
$permissionSlugs['coaches']['update'],
$permissionSlugs['coaches']['view'],
$permissionSlugs['coaches']['delete'],
])
<div class="d-flex align-items-center gap-1">
        <a class="btn btn-primary" href="{{ route('admin.workshops.index',
            ['coachUuid' => $coachUuid, 'status' => 'active']
        ) }}" title="{{ trans('common.view_action') }}">
            <i class="bi bi-calendar-week"></i>
        </a>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle"
            type="button" id="coachActionsDropdown{{ $coachUuid }}" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="coachActionsDropdown{{ $coachUuid }}">
            @can($permissionSlugs['coaches']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.coaches.edit', $coachUuid) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['coaches']['view'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.coaches.view', $coachUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan

            @can($permissionSlugs['coaches']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.coaches.delete', ['coachUuid' => $coachUuid]) }}"
                        data-table-id="coaches-table">
                        {{ trans('common.delete_action')}}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>
@else
{{'-'}}
@endcanany
