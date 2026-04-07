<div class="btn-group">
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
            <li>
                <a
                    class="dropdown-item"
                    href="{{
                        route('admin.workplaces.my-services.edit', [
                            'workplaceUuid' => $workplaceUuid,
                            'serviceUuid' => $serviceUuid,
                        ])
                    }}"
                >
                    {{ trans('common.edit_action') }}
                </a>
            </li>

            @if ($serviceType === 'csv')
                <li>
                    <a
                        class="dropdown-item"
                        href="{{
                            route('admin.workplaces.my-services.download', [
                                'workplaceUuid' => $workplaceUuid,
                                'serviceUuid' => $serviceUuid,
                            ])
                        }}"
                    >
                        Download CSV
                    </a>
                </li>
            @endif

            <li>
                <form
                    method="post"
                    action="{{
                        route('admin.workplaces.my-services.destroy', [
                            'workplaceUuid' => $workplaceUuid,
                            'serviceUuid' => $serviceUuid,
                        ])
                    }}"
                    onsubmit="return confirm('Delete this service?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item">
                        {{ trans('common.delete_action') }}
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
