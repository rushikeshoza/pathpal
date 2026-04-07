@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('speciality.module_name'),])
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
            <a class="btn btn-primary" target="_self" href="{{ route('admin.specialities.index') }}" role="button">
                <i class="bi bi-arrow-left"></i>
            </a>
            <table class="table table-centered table-nowrap mb-0
                table-striped border-2 table-bordered table-responsive">
                <caption hidden>
                    {{ trans('speciality.module_name') }}
                </caption>
                <tbody>
                    <tr>
                        <th scope="row"><b>{{ trans('speciality.name') }}:</b></th>
                        <td>{{ $speciality->name }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('common.created_at') }}:</b></th>
                        <td>{{ $speciality->created_at }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('common.updated_at') }}:</b></th>
                        <td>{{ $speciality->updated_at }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
