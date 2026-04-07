@php
    /** @var string $blockUuid */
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
            @can('blocked-users-view')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{ route('admin.blocked-users.view', ['blockUuid' => $blockUuid]) }}"
                    >
                        {{ trans('common.view_action') }}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>

