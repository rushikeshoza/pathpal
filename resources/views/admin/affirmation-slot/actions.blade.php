@canany([
    $permissionSlugs['affirmation-slots']['view'],
    $permissionSlugs['affirmation-slots']['delete'],
])
    <div class="d-flex align-items-center gap-1">
        @can($permissionSlugs['affirmation-slots']['view'])
            <a
                class="btn btn-primary btn-sm"
                href="{{ route('admin.affirmation-slots.show', ['slotUuid' => $slotUuid]) }}"
                title="{{ trans('common.view_action') }}"
            >
                <i class="bi bi-eye"></i>
            </a>
        @endcan
        @can($permissionSlugs['affirmation-slots']['delete'])
            <a
                class="btn btn-danger btn-sm delete-btn"
                data-target="#confirmDeleteModal"
                data-delete-url="{{ route('admin.affirmation-slots.delete', ['slotUuid' => $slotUuid]) }}"
                data-table-id="affirmation-slots-table"
            >
                <i class="bi bi-trash"></i>
            </a>
        @endcan
    </div>
@else
    {{ '-' }}
@endcanany
