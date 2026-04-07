<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can('users-update')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.users.edit', $userUuid) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can('users-view')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.users.view', $userUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan
            @can('users-change-password')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.users.change-password', $userUuid) }}">
                        {{ trans('passwords.change_password.title')}}
                    </a>
                </li>
            @endcan
            @can('users-delete')
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.users.delete', ['userUuid' => $userUuid]) }}"
                    data-table-id="users-table">
                        {{ trans('common.delete_action')}}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>
