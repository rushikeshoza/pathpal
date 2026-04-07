@canany([
    $permissionSlugs['roles']['update'],
    $permissionSlugs['roles']['view'],
    $permissionSlugs['roles']['delete'],
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['roles']['update'])
                <li>
                    <a href="{{ route('admin.roles.edit', $roleUuid) }}" class="dropdown-item">
                        <i class="glyphicon glyphicon-edit"></i> {{ trans ('common.edit_action') }}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['roles']['view'])
                <li>
                    <a href="{{ route('admin.roles.view', $roleUuid) }}" class="dropdown-item">
                        <i class="glyphicon glyphicon-view"></i> {{ trans ('common.view_action') }}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['roles']['delete'])
                <li>
                    <a class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.roles.delete', ['roleUuid' => $roleUuid]) }}"
                    data-table-id="roles-table">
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
