<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['reviews']['change-status'])
            <li>
                <a
                    title="Change Status"
                    data-table-id="reviews-table"
                    data-target="#changeStatusModel"
                    class="dropdown-item change-status-btn"
                    data-current-status="{{ $currentStatus }}"
                    data-change-status-url="{{ route(
                        'admin.reviews.change-status',
                        ['reviewUuid' => $reviewUuid]
                    ) }}"
                >
                {{ trans('common.change_status')}}

                </a>
            </li>
            @endcan
            @can($permissionSlugs['reviews']['view'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.reviews.view', $reviewUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan
            
        </ul>
    </div>
</div>

