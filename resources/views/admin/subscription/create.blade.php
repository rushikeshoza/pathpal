@extends('admin.layouts.main')

@php
$title = trans('common.create_title', ['module' => trans('subscription.module_name')]);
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
        <form method="post" action="{{ route('admin.subscriptions.store') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-6">
                    <label for="name">{{ trans('subscription.name') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                        class="form-control" placeholder="{{ trans('subscription.name') }}">
                </div>

                <div class="col-6">
                    <label for="validity">{{ trans('subscription.select_validity') }}
                    </label>
                    <select class="form-control" name="validity" id="validity">
                        <option value="">-- Select Plan Type --</option>
                        <option value="monthly">{{ trans('subscription.yearly') }}</option>
                        <option value="yearly">{{ trans('subscription.monthly') }}</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="start_date">{{ trans('subscription.start_date') }}
                    </label>
                    <input type="date" value="{{ old('start_date') }}" name="start_date" class="form-control"
                        id="start_date" placeholder="{{ trans('subscription.start_date') }}" />
                </div>

                <div class="col-6">
                    <label for="end_date">{{ trans('subscription.end_date') }}
                    </label>
                    <input type="date" value="{{ old('end_date') }}" name="end_date" class="form-control"
                        id="end_date" placeholder="{{ trans('subscription.end_date') }}" />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label for="trial_plan">{{ trans('subscription.trial_plan') }}
                    </label>
                    <select class="form-control" name="trial_plan" id="trial_plan">
                        <option value="">-- Select Trial Plan --</option>
                        <option value="1">{{ trans('subscription.yes') }}</option>
                        <option value="0">{{ trans('subscription.no') }}</option>
                    </select>
                </div>
                <div class="col-6">
                    <label for="status">{{ trans('subscription.status') }}
                    </label>
                    <select class="form-control" name="status" id="status">
                        <option value="">-- Select Subscription Status --</option>
                        <option value="1">{{ trans('subscription.active') }}</option>
                        <option value="0">{{ trans('subscription.inactive') }}</option>
                    </select>
                </div>
            </div>

            <div id="price_section" class="row mb-3">
                <div class="col-6">
                    <label for="discount">{{ trans('subscription.discount') }} (%)</label>
                    <input type="text" value="0" name="discount" class="form-control"
                        id="discount" placeholder="{{ trans('subscription.discount') }}" />
                </div>

                <div class="col-6">
                    <label for="price">{{ trans('subscription.price') }}
                    </label>
                    <input type="text" value="0" name="price" class="form-control"
                        id="price" placeholder="{{ trans('subscription.price') }}" />
                </div>
            </div>

            <div class="col-12">
                <label for="last_name">{{ trans('subscription.description') }}</label>
                <textarea id="description" name="description" value="{{ old('description') }}" class="form-control"
                    placeholder="{{ trans('subscription.description') }}" rows="5"></textarea>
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
{!! JsValidator::formRequest('App\Http\Requests\Subscription\SubscriptionCreateRequest') !!}
@endpush
