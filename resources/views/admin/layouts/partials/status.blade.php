@can($permissionName ?? '')
<a
    title="Change Status"
    data-table-id="{{ $tableId }}"
    data-target="#changeStatusModel"
    data-current-status="{{ $status }}"
    data-change-status-url="{{ $url }}"
    class="change-status-btn badge {{ $status === '1' ? 'bg-success' : 'bg-danger' }}"
>
    {{ $status === "1" ? trans('common.active') : trans('common.inactive') }}
</a>
@else
<span class="badge {{ $status === '1' ? 'bg-success' : 'bg-danger' }}">
    {{ $status === "1" ? trans('common.active') : trans('common.inactive') }}
</span>
@endcan
