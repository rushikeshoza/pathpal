@extends('admin.layouts.main')
@php
$title = trans('common.edit_title', ['module' => trans('subscription.module_name')]);
@endphp
@section('title')
{{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{ $title }}</h2>
    </div>
</div>

<div class="card border-0 shadow components-section">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <form method="post" action="{{ route('admin.subscriptions.update',
            ['subscriptionUuid' => $subscription->uuid]) }}">
            @csrf

            <div class="row mb-3">
                <div class="col-6">
                    <label for="name">{{ trans('subscription.name') }}</label>
                    <input id="name" name="name" type="text" value="{{ $subscription->name }}"
                        class="form-control" placeholder="{{ trans('subscription.name') }}">
                </div>

                <div class="col-6">
                    <label for="validity">{{ trans('subscription.select_validity') }}
                    </label>
                    <select class="form-control" name="validity" id="validity">
                        <option value="monthly" {{ $subscription->validity === 'monthly' ? 'selected' : '' }}>
                            {{ trans('subscription.yearly') }}</option>
                        <option value="yearly" {{ $subscription->validity === 'yearly' ? 'selected' : '' }}>
                            {{ trans('subscription.monthly') }}</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="start_date">{{ trans('subscription.start_date') }}
                    </label>
                    <input type="date" value="{{ $subscription->start_date }}" name="start_date"
                        class="form-control" id="start_date"
                        placeholder="{{ trans('subscription.start_date') }}" />
                </div>

                <div class="col-6">
                    <label for="end_date">{{ trans('subscription.end_date') }}
                    </label>
                    <input type="date" value="{{ $subscription->end_date }}" name="end_date"
                        class="form-control" id="end_date"
                        placeholder="{{ trans('subscription.end_date') }}" />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label for="trial_plan">{{ trans('subscription.trial_plan') }}
                    </label>
                    <select class="form-control" name="trial_plan" id="trial_plan">
                        <option value="">-- Select Trial Plan --</option>
                        <option value="1" {{ $subscription->trial_plan === "1" ? 'selected' : '' }}>
                            {{ trans('subscription.yes') }}</option>
                        <option value="0" {{ $subscription->trial_plan === "0" ? 'selected' : '' }}>
                            {{ trans('subscription.no') }}</option>
                    </select>
                </div>

                @can($permissionSlugs['subscriptions']['change-status'])
                <div class="col-6">
                    <label for="status">{{ trans('common.status') }}</label>
                    <div class="input-group">
                        <select name="status" class="form-select" aria-label="select Status">
                            <option value="1" {{ $subscription->status === '1' ? 'selected' : '' }}>
                                {{ trans('common.active') }}
                            </option>
                            <option value="0" {{ $subscription->status === '0' ? 'selected' : '' }}>
                                {{ trans('common.inactive') }}
                            </option>
                        </select>
                    </div>
                </div>
                @endcan
            </div>

            <div id="price_section" class="row mb-3">
                <div class="col-6">
                    <label for="discount">{{ trans('subscription.discount') }} (%)</label>
                    <input type="text" value="{{ $subscription->discount }}" name="discount"
                        class="form-control" id="discount"
                        placeholder="{{ trans('subscription.discount') }}" />
                </div>

                <div class="col-6">
                    <label for="price">{{ trans('subscription.price') }}
                    </label>
                    <input type="text" value="{{ $subscription->price }}" name="price" class="form-control"
                        id="price" placeholder="{{ trans('subscription.price') }}" />
                </div>
            </div>

            <div class="col-12">
                <label for="last_name">{{ trans('subscription.description') }}</label>
                <textarea id="description" name="description" class="form-control" rows="5">{{
                 $subscription->description }}</textarea>
            </div>


    </div>

    <div class="col-span-6 sm:col-full">
        <a target="_self" href="{{ route('admin.subscriptions.index') }}">
            <button class="btn btn-danger" type="button">{{ trans('common.cancel_action') }}</button>
        </a>
        <button class="btn btn-primary" type="submit">{{ trans('common.save_action') }}</button>
    </div>
    </form>
</div>
</div>
@endsection

@push('scripts')
@vite([
'resources/js/admin/subscription.js',
])
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Subscription\SubscriptionUpdateRequest') !!}
@endpush
