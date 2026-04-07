<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can('front-users-update')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.front-users.edit', $userUuid) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can('front-users-view')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.front-users.view', $userUuid) }}"
                        data-bs-placement="top">
                        {{ trans('common.view_action')}}
                    </a>
                </li>
            @endcan
           
            @can('front-users-change-status')
                @php
                    $isSuspended = isset($userStatus) && (string)
                    $userStatus === \App\Enums\UserStatusEnum::SUSPENDED->value;
                    $blockLabel = $isSuspended ? trans('user.unblock_user') : trans('user.block_user');
                    $confirmText = $isSuspended ? trans('user.unblock_user_confirm') : trans('user.block_user_confirm');
                @endphp
                <li>
                    <a
                        class="dropdown-item block-user-btn"
                        href="#"
                        data-block-url="{{ route('admin.front-users.block', ['userUuid' => $userUuid]) }}"
                        data-confirm-text="{{ e($confirmText) }}"
                        data-table-id="front-user-table"
                    >
                        {{ $blockLabel }}
                    </a>
                </li>
            @endcan

            @can('front-users-delete')
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.front-users.delete', ['userUuid' => $userUuid]) }}"
                    data-table-id="front-user-table">
                        {{ trans('common.delete_action')}}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>
