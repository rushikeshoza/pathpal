@canany([
    $permissionSlugs['cities']['update'],
    $permissionSlugs['cities']['delete'],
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
            @can($permissionSlugs["cities"]["update"])
            <li>
                <a class="dropdown-item" href="{{ route('admin.cities.edit', $cityUuid) }}">
                    {{ trans('common.edit_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs["cities"]["delete"])
            <li>
                <a
                    data-table-id="cities-table"
                    class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.cities.delete', ['cityUuid' => $cityUuid]) }}"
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
