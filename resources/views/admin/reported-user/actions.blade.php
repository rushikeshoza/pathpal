@php
    /** @var string $reportUuid */
@endphp

<div class="btn-group">
    <div class="dropdown">
        <button
            class="btn btn-primary dropdown-toggle"
            type="button"
            id="dropdownMenuButton1"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <i class="bi bi-gear"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
            @can('reported-users-view')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.reported-users.view', ['reportUuid' => $reportUuid]) }}"
                    >
                        {{ trans('common.view_action') }}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>

