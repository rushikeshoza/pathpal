<div>
    @can($permissionSlugs['subscription-plans']['update'])
        <a
            class="btn btn-sm btn-outline-primary"
            href="{{ route('admin.subscription-plans.edit', $planUuid) }}"
        >
            {{ trans('subscription_plans.actions.edit_pricing') }}
        </a>
    @endcan
</div>
