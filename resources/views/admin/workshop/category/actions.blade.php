@can($permissionSlugs['workshops']['delete'])
    <form
        method="post"
        action="{{ route('admin.workshops.categories.delete', ['categoryId' => $categoryId]) }}"
    >
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" type="submit">
            {{ trans('common.delete_action') }}
        </button>
    </form>
@else
    -
@endcan

