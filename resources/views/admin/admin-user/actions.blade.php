@canany([
    $permissionSlugs['admin-users']['update'],
    $permissionSlugs['admin-users']['view'],
    $permissionSlugs['admin-users']['delete'],
    $permissionSlugs['admin-users']['change-password']
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['admin-users']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.admin-users.edit', $adminUserUuid) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['admin-users']['view'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.admin-users.view', $adminUserUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['admin-users']['change-password'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.admin-users.change-password', $adminUserUuid) }}">
                        {{ trans('passwords.change_password.title')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['admin-users']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.admin-users.delete', ['adminUserUuid' => $adminUserUuid]) }}"
                    data-table-id="admin-users-table">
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
