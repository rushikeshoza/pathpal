@extends('admin.layouts.main')
@php
$title = trans('common.view_title', ['module' => trans('subscription.module_name'),])
@endphp

@section('title')
{{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{$title}}</h2>
    </div>
</div>

<div class="card border-0 shadow components-section">
    <div class="card-body">
        <a class="btn btn-primary" target="_self" href="{{ route('admin.subscriptions.index') }}" role="button">
            <i class="bi bi-arrow-left"></i>
        </a>
        <table class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered table-responsive">
            <caption hidden>
                {{ trans ('subscription.module_name') }}
            </caption>
            <tbody>
                <tr>
                    <th scope="row"><b>{{ trans ('subscription.uuid') }}:</b></th>
                    <td>{{ $subscription->uuid }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.name') }}:</b></th>
                    <td>{{$subscription->name}}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.validity') }}:</b></th>
                    <td>{{ $subscription->validity }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.start_date') }}:</b></th>
                    <td>{{ $subscription->start_date }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.end_date') }}:</b></th>
                    <td>{{ $subscription->end_date }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.discount') }}:</b></th>
                    <td>{{ $subscription->discount }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.price') }}:</b></th>
                    <td>{{ $subscription->price }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.trial_plan') }}:</b></th>
                    <td>{{ $subscription->trial_plan ? trans ('subscription.yes') :
                     trans ('subscription.no') }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('subscription.description') }}:</b></th>
                    <td>{{ $subscription->description }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('common.status') }}:</b></th>
                    <td style="font-size: 20px;">
                        <span class="badge @if ($subscription->status === 1) bg-success @else bg-danger @endif">
                            {{ $subscription->status === 1 ? trans ('common.active') : trans ('common.inactive') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
