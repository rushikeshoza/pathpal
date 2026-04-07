@canany([
    $permissionSlugs['resources']['update'],
    $permissionSlugs['resources']['delete'],
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['resources']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.resources.edit',
                        ['resourceUuid' => $resourceUuid]) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['resources']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.resources.delete', ['resourceUuid' => $resourceUuid]) }}"
                        data-table-id="resources-table">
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
