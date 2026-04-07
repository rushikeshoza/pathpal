<div class="btn-group">
    @can($permissionSlugs['templates']['update'])
        <a
            class="btn btn-sm btn-gray-800"
            href="{{ route('admin.templates.edit', ['templateUuid' => $templateUuid]) }}"
        >
            {{ trans('common.edit_action') }}
        </a>
    @endcan
</div>
