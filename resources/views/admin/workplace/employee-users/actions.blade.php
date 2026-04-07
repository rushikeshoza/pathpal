@php
    $hasLinkedUser = trim((string) ($userUuid ?? '')) !== '';
    $rosterUuidTrim = trim((string) ($rosterUuid ?? ''));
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
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            @can('workplaces-reassign-employees')
                @if ($rosterUuidTrim !== '')
                    <li>
                        <button
                            type="button"
                            class="dropdown-item workplace-employee-reassign-trigger"
                            data-bs-toggle="modal"
                            data-bs-target="#workplaceEmployeeReassignModal"
                            data-roster-uuid="{{ $rosterUuidTrim }}"
                            data-current-workplace-id="{{ (int) ($currentWorkplaceId ?? 0) }}"
                        >
                            {{ trans('workplace.employee_reassign.action') }}
                        </button>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @endif
            @endcan
            @can('users-update')
                @if ($rosterUuidTrim !== '')
                    <li>
                        <a
                            class="dropdown-item"
                            href="{{ route('admin.workplace-employee-users.edit', $rosterUuidTrim) }}"
                        >
                            Edit
                        </a>
                    </li>
                @endif
            @endcan

            @if ($hasLinkedUser)
                @can('users-change-status')
                    @php
                        $isBlocked = strtoupper((string) $status) === 'SUSPENDED';
                    @endphp

                    <li>
                        <form
                            method="post"
                            action="{{
                                $isBlocked
                                    ? route('admin.workplace-employee-users.unblock', $rosterUuidTrim)
                                    : route('admin.workplace-employee-users.block', $rosterUuidTrim)
                            }}"
                        >
                            @csrf
                            @method('PUT')
                            <button type="submit" class="dropdown-item">
                                {{ $isBlocked ? 'Unblock' : 'Block' }}
                            </button>
                        </form>
                    </li>
                @endcan
            @endif

            @can('users-delete')
                @if ($rosterUuidTrim !== '')
                    <li>
                        <a
                            class="dropdown-item delete-btn"
                            data-target="#confirmDeleteModal"
                            data-delete-url="{{ route('admin.workplace-employee-users.destroy', $rosterUuidTrim) }}"
                            data-table-id="workplace-employee-users-table"
                        >
                            Delete
                        </a>
                    </li>
                @endif
            @endcan
        </ul>
    </div>
</div>
