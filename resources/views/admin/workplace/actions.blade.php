<div class="d-flex align-items-center gap-1">
    @can('workplaces-manage-services')
        <a
            class="btn btn-primary"
            href="{{ route('admin.workplaces.manage-services', ['workplaceUuid' => $workplaceUuid]) }}"
            title="{{ trans('workplace.actions.manage_services') }}"
        >
            <i class="bi bi-wrench-adjustable"></i>
        </a>
    @endcan

    @can('workplaces-import-employees')
        <a
            class="btn btn-primary"
            href="{{ route('admin.workplaces.employees.import', ['workplaceUuid' => $workplaceUuid]) }}"
            title="{{ trans('workplace.csv_import.actions.import_csv') }}"
        >
            <i class="bi bi-file-earmark-arrow-up"></i>
        </a>
    @endcan

    <div class="dropdown">
        <button
            class="btn btn-primary dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu">
            @can('workplaces-update')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.workplaces.edit', ['workplaceUuid' => $workplaceUuid]) }}"
                    >
                        {{ trans('workplace.actions.edit_workplace') }}
                    </a>
                </li>
            @endcan

            @can('workplaces-delete')
                <li>
                    <a
                        class="dropdown-item delete-btn"
                        data-target="#confirmDeleteModal"
                        data-delete-url="{{ route('admin.workplaces.delete', ['workplaceUuid' => $workplaceUuid]) }}"
                        data-table-id="workplace-table"
                    >
                        {{ trans('workplace.actions.delete_workplace') }}
                    </a>
                </li>
            @endcan

            @can('workplaces-assign-subscription')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.workplaces.assign-subscription', ['workplaceUuid' => $workplaceUuid]) }}"
                    >
                        {{ trans('workplace.actions.assign_subscription') }}
                    </a>
                </li>
            @endcan

            @can('workplaces-view-employees')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.workplaces.employees', ['workplaceUuid' => $workplaceUuid]) }}"
                    >
                        {{ trans('workplace.actions.view_employees') }}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>
