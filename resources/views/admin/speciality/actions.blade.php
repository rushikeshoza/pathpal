@canany([
$permissionSlugs['specialities']['update'],
$permissionSlugs['specialities']['view'],
$permissionSlugs['specialities']['delete'],
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['specialities']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.specialities.edit', $specialityUuid) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['specialities']['view'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.specialities.view', $specialityUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan

            @can($permissionSlugs['specialities']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.specialities.delete',
                            ['specialityUuid' => $specialityUuid]) }}"
                        data-table-id="specialities-table">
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
