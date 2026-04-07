@canany([
    $permissionSlugs['states']['update'],
    $permissionSlugs['states']['delete'],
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
            @can($permissionSlugs["states"]["update"])
            <li>
                <a class="dropdown-item" href="{{ route('admin.states.edit', $stateUuid) }}">
                    {{ trans('common.edit_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs["states"]["delete"])
            <li>
                <a
                    data-table-id="states-table"
                    class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.states.delete', ['stateUuid' => $stateUuid]) }}"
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
