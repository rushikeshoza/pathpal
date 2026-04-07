@can($permissionSlugs['affirmations']['update'])
    @if ($affirmation->is_active)
        <form
            method="post"
            action="{{ route('admin.affirmations.toggle', ['type' => $canonicalType]) }}"
            class="d-inline"
        >
            @csrf
            @method('PATCH')
            <input type="hidden" name="is_active" value="0">
            <button type="submit" class="btn btn-sm btn-outline-warning">
                {{ trans('affirmation.disable') }}
            </button>
        </form>
    @else
        <form
            method="post"
            action="{{ route('admin.affirmations.toggle', ['type' => $canonicalType]) }}"
            class="d-inline"
        >
            @csrf
            @method('PATCH')
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="btn btn-sm btn-outline-success">
                {{ trans('affirmation.enable') }}
            </button>
        </form>
    @endif
@else
    {{ '-' }}
@endcan
