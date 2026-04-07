@canany([
    $permissionSlugs['countries']['update'],
    $permissionSlugs['countries']['delete'],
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
            @can($permissionSlugs["countries"]["update"])
            <li>
                <a class="dropdown-item" href="{{ route('admin.countries.edit', $countryUuid) }}">
                    {{ trans('common.edit_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs["countries"]["delete"])
            <li>
                <a
                    data-table-id="countries-table"
                    class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.countries.delete', ['countryUuid' => $countryUuid]) }}"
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
