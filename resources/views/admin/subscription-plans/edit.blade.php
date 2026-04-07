@extends('admin.layouts.main')

@php
    $title = trans('subscription_plans.edit_title');
    $pctMin = (int) config('subscription_plans.percent_discount_min');
    $pctMax = (int) config('subscription_plans.percent_discount_max');
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted mb-0">{{ $plan->name }}</p>
        </div>
        <a
            class="btn btn-outline-gray-600"
            href="{{ route('admin.subscription-plans.index') }}"
        >
            {{ trans('subscription_plans.actions.back') }}
        </a>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])

            <p class="small text-muted">
                {{ trans('subscription_plans.hints.stripe_price') }}
            </p>

            <form
                method="post"
                action="{{ route('admin.subscription-plans.update', $plan->uuid) }}"
                novalidate
            >
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label
                            class="form-label"
                            for="price"
                        >
                            {{ trans('subscription_plans.fields.price') }}
                        </label>
                        <input
                            id="price"
                            name="price"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $plan->originalPrice) }}"
                        >
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <p class="form-label mb-1">
                            {{ trans('subscription_plans.fields.final_price') }}
                        </p>
                        <div class="form-control-plaintext">
                            ${{ number_format($plan->finalPrice, 2) }}
                            <span class="text-muted small">
                                (preview; recalculated on save from base + discount)
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label
                            class="form-label"
                            for="discount_type"
                        >
                            {{ trans('subscription_plans.fields.discount_type') }}
                        </label>
                        <select
                            id="discount_type"
                            name="discount_type"
                            class="form-select @error('discount_type') is-invalid @enderror"
                        >
                            @foreach (\App\Enums\SubscriptionPlanDiscountTypeEnum::cases() as $case)
                                <option
                                    value="{{ $case->value }}"
                                    @selected(old('discount_type', $plan->discountType ?? 'none') === $case->value)
                                >
                                    {{ trans('subscription_plans.discount_types.' . $case->value) }}
                                </option>
                            @endforeach
                        </select>
                        @error('discount_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label
                            class="form-label"
                            for="discount_value"
                        >
                            {{ trans('subscription_plans.fields.discount_value') }}
                        </label>
                        <input
                            id="discount_value"
                            name="discount_value"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            class="form-control @error('discount_value') is-invalid @enderror"
                            value="{{ old('discount_value', $plan->discountValue ?? '') }}"
                        >
                        <div class="form-text">
                            {{ trans(
                                'subscription_plans.hints.discount_percent',
                                ['min' => $pctMin, 'max' => $pctMax],
                            ) }}
                        </div>
                        <div class="form-text">
                            {{ trans('subscription_plans.hints.discount_fixed') }}
                        </div>
                        @error('discount_value')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h6 class="text-muted mb-2">{{ trans('subscription_plans.fields.benefits') }}</h6>
                @if (! empty($plan->benefits))
                    <ul class="ps-3">
                        @foreach ($plan->benefits as $benefit)
                            <li>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">—</p>
                @endif

                <button
                    type="submit"
                    class="btn btn-primary mt-3"
                >
                    {{ trans('subscription_plans.actions.save') }}
                </button>
            </form>
        </div>
    </div>
@endsection
