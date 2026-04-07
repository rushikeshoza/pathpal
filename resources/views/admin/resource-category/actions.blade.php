@canany([
    $permissionSlugs['resource-category']['update'],
    $permissionSlugs['resource-category']['delete'],
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['resource-category']['update'])
                <li>
                    <a class="dropdown-item" href="{{ route('admin.resource-categories.edit',
                        ['resourceCategoryUuid' => $resourceCategoryUuid]) }}">
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['resource-category']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.resource-categories.delete',
                            ['resourceCategoryUuid' => $resourceCategoryUuid]) }}"
                        data-table-id="resource-categories-table">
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
