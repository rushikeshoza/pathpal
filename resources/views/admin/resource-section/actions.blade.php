@canany([
    $permissionSlugs['resource-section']['update'],
    $permissionSlugs['resource-section']['delete'],
])
<div class='btn-group'>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs['resource-section']['update'])
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.resource-sections.edit',
                            ['resourceSectionUuid' => $resourceSectionUuid]) }}"
                    >
                        {{ trans('common.edit_action')}}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['resource-section']['delete'])
                <li>
                    <a class="dropdown-item delete-btn" data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.resource-sections.delete',
                            ['resourceSectionUuid' => $resourceSectionUuid]) }}"
                        data-table-id="resource-sections-table">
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
