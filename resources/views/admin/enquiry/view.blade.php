@extends('admin.layouts.main')
@php
$title = trans('common.view_title', ['module' => trans('enquiry.module_name'),])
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
        <a role="button" target="_self" class="btn btn-primary" href="{{ route('admin.enquiry.index') }}">
            <i class="bi bi-arrow-left"></i>
        </a>

        <table class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered table-responsive">
            <caption hidden>{{ trans ('admin-user.module_name') }}</caption>

            <tbody>
                <tr>
                    <th scope="row"><b>{{ trans ('enquiry.name') }}:</b></th>
                    <td>{{$enquiry->name}}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('enquiry.email') }}:</b></th>
                    <td>{{ $enquiry->email }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('enquiry.subject') }}:</b></th>
                    <td>{{ $enquiry->subject }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('enquiry.message') }}:</b></th>
                    <td style="white-space: normal;">{{ $enquiry->message }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('common.status') }}:</b></th>
                    <td style="font-size: 20px;">
                        <span class="badge @if ($enquiry->status === '1') bg-success @else bg-danger @endif">
                            {{ $enquiry->status === '1' ? trans ('common.active') : trans ('common.inactive') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
