@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('front-user.module_name'),])
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    @php
        $user = $user ?? null;
    @endphp
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{$title}}</h2>
        </div>
    </div>

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            <a class="btn btn-primary" target="_self" href="{{ route('admin.front-users.index') }}" role="button">
                <i class="bi bi-arrow-left"></i>
            </a>
            <table class="table table-centered table-nowrap mb-0
                table-striped border-2 table-bordered table-responsive">
                <caption hidden>
                    {{ trans('front-user.module_name') }}
                </caption>
                <tbody>
                    @if ($user)
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.name') }}:</b>
                        </th>
                        <td>
                            {{ $user->first_name . ' ' . $user->last_name }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.email') }}:</b>
                        </th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.mobile_number') }}:</b>
                        </th>
                        <td>{{ $user->profile?->mobile_number }}</td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.country') }}:</b>
                        </th>
                        <td>{{ $user->profile?->country?->name }}</td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.address') }}:</b>
                        </th>
                        <td>
                            {{ collect([
                                $user->profile?->address,
                                $user->profile?->city?->name,
                                $user->profile?->country?->name,
                                $user->profile?->postal_code
                            ])->filter()->implode(', ') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <b>{{ trans('user.date_of_birth') }}:</b>
                        </th>
                        <td>{{ $user->profile?->date_of_birth?->format('Y-m-d') }}</td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <b>{{ trans('common.status') }}:</b>
                        </th>
                        <td class="text-break">
                            {{ $user->status }}
                        </td>
                    </tr>
                    @else
                        <tr>
                            <td colspan="2">-</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
