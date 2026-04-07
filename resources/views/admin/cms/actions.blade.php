@canany([
    $permissionSlugs['cms']['update'],
    $permissionSlugs['cms']['view'],
    $permissionSlugs['cms']['delete'],
])
<div class="btn-group">
    <div class="dropdown">
        <button
            type="button"
            aria-expanded="false"
            id="dropdownMenuButton1"
            data-bs-toggle="dropdown"
            class="btn btn-primary dropdown-toggle"
        >
            <i class="bi bi-gear"></i>
        </button>

        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can($permissionSlugs["cms"]["update"])
            <li>
                <a class="dropdown-item" href="{{ route('admin.cms.edit', $cmsUuid) }}">
                    {{ trans('common.edit_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs["cms"]["view"])
            <li>
                <a class="dropdown-item" href="{{ route('admin.cms.view', $cmsUuid) }}" data-bs-placement="top">
                    {{ trans('common.view_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs["cms"]["delete"])
            <li>
                <a
                    data-table-id="cms-table"
                    class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.cms.delete', ['cmsUuid' => $cmsUuid]) }}"
                >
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
