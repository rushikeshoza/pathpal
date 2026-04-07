@canany([
    $permissionSlugs['enquiries']['view'],
    $permissionSlugs['enquiries']['delete'],
    $permissionSlugs['enquiries']['change-status'],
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
            @can($permissionSlugs['enquiries']['delete'],)
            <li>
                <a
                    title="Delete"
                    data-table-id="enquiry-table"
                    class="dropdown-item delete-btn"
                    data-target="#confirmDeleteModal"
                    data-delete-url="{{ route('admin.enquiry.delete', ['enquiryUuid' => $enquiryUuid]) }}"
                >
                    {{ trans('common.delete_action')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs['enquiries']['change-status'])
            <li>
                <a
                    title="Change Status"
                    data-table-id="enquiry-table"
                    data-target="#changeStatusModel"
                    class="dropdown-item change-status-btn"
                    data-current-status="{{ $currentStatus }}"
                    data-change-status-url="{{ route(
                        'admin.enquiry.change-status',
                        ['enquiryUuid' => $enquiryUuid]
                    ) }}"
                >
                    {{ trans('common.change_status')}}
                </a>
            </li>
            @endcan

            @can($permissionSlugs['enquiries']['view'])
            <li>
                <a
                    class="dropdown-item"
                    data-bs-placement="top"
                    href="{{ route('admin.enquiry.view', $enquiryUuid) }}"
                >
                    {{ trans('common.view_action')}}
                </a>
            </li>
            @endcan
        </ul>
    </div>
</div>
@else
{{'-'}}
@endcanany
