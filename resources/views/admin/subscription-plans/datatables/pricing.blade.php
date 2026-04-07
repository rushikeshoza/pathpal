@php
    $base = $plan->price !== null && $plan->price !== ''
        ? (float) $plan->price
        : null;
    $final = $plan->final_price !== null && $plan->final_price !== ''
        ? (float) $plan->final_price
        : $base;
    $interval = $plan->billing_interval ?? null;
    $discountKey = 'subscription_plans.discount_types.' . ($plan->discount_type ?? 'none');
    $discountLabel = trans($discountKey);
    if ($discountLabel === $discountKey) {
        $discountLabel = (string) ($plan->discount_type ?? '');
    }
@endphp
@if ($base !== null)
    <div>
        <span class="text-muted small">Base</span>
        CAD {{ number_format($base, 2) }}
        @if (! empty($interval))
            <span class="text-muted">
                / {{ strtolower((string) $interval) }}
            </span>
        @endif
    </div>
    @if ($final !== null && abs($base - $final) > 0.001)
        <div class="mt-1">
            <span class="text-muted small">After discount</span>
            <strong>CAD {{ number_format($final, 2) }}</strong>
            @if ($discountLabel !== '')
                <span class="badge bg-light text-dark ms-1">{{ $discountLabel }}</span>
            @endif
        </div>
    @endif
@else
    <span class="text-muted">—</span>
@endif
