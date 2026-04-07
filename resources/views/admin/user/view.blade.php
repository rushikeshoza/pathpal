@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('admin-user.module_name'),])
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
        <a class="btn btn-primary"
            target="_self"
            href="{{ route('admin.users.index') }}"
            role="button">
            <i class="bi bi-arrow-left"></i>
        </a>
        <table
            class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered table-responsive">
            <caption hidden>
                {{ trans ('user.module_name') }}
            </caption>
            <tbody>
                <tr>
                    <th scope="row"><b>{{ trans ('user.first_name') }}:</b></th>
                    <td>{{$user->first_name}}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('user.last_name') }}:</b></th>
                    <td>{{ $user->last_name }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('user.email') }}:</b></th>
                    <td>{{ $user->email }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('user.mobile_number') }}:</b></th>
                    <td>{{ $user->mobile_number }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('user.date_of_birth') }}:</b></th>
                    <td>{{ $user->date_of_birth }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('common.status') }}:</b></th>
                    <td style="font-size: 20px;">
                        <span class="badge @if ($user->status === '1') bg-success @else bg-danger @endif">
                            {{ $user->status === '1' ? trans ('common.active') : trans ('common.inactive') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
