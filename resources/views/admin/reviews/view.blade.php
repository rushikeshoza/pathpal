@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('review.module_name'),])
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
            href="{{ route('admin.reviews.index') }}"
            role="button">
            <i class="bi bi-arrow-left"></i>
        </a>
        <table
            class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered table-responsive">
            <caption hidden>
                {{ trans ('review.module_name') }}
            </caption>
            <tbody>
                <tr>
                    <th scope="row"><b>{{ trans ('review.first_name') }}:</b></th>
                    <td>{{$review->first_name}}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('review.last_name') }}:</b></th>
                    <td>{{ $review->last_name }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('review.email') }}:</b></th>
                    <td>{{ $review->email }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('review.mobile_number') }}:</b></th>
                    <td>{{ $review->mobile_number }}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('review.ratings') }}:</b></th>
                    <td>{{ $review->ratings }}</td>
                </tr>
                <tr>
                    <th scope="row"><b>{{ trans('review.review') }}:</b></th>
                    <td style="white-space: normal;">{{ $review->review }}</td>
                </tr>
                <tr>
                    <th scope="row"><b>{{ trans ('common.status') }}:</b></th>
                    <td style="font-size: 20px;">
                        <span class="badge @if ($review->status === '1') bg-success @else bg-danger @endif">
                            {{ $review->status === '1' ? trans ('common.active') : trans ('common.inactive') }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
