<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can('subscriptions-update')
            <li>
                <a class="dropdown-item" href="{{ route('admin.subscriptions.edit', $subscriptionUuid) }}">
                    {{ trans('common.edit_action')}}
                </a>
            </li>
            @endcan
            @can('subscriptions-view')
            <li>
                <a class="dropdown-item" href="{{ route('admin.subscriptions.view', $subscriptionUuid) }}"
                    data-bs-placement="top">
                    {{ trans('common.view_action')}}
                </a>
            </li>
            @endcan
            @can('subscriptions-delete')
            <li>
                <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                data-delete-url="{{ route('admin.subscriptions.delete',
                    ['subscriptionUuid' => $subscriptionUuid]) }}" data-table-id="subscription-table">
                    {{ trans('common.delete_action')}}
                </a>
            </li>
            @endcan
        </ul>
    </div>
</div>
