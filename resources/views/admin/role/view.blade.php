@extends('admin.layouts.main')
@php
     $title = trans('common.view_title', ['module' => trans('role.module_name'),])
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
        <table
            class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered table-responsive">
            <caption hidden>
                Roles
            </caption>
            <tbody>
                <tr>
                    <th scope="row"><b>{{ trans ('role.name') }}:</b></th>
                    <td>{{$role->name}}</td>
                </tr>

                <tr>
                    <th scope="row"><b>{{ trans ('permission.module_name_plural') }}:</b></th>
                    <td>
                        @php
                            $modules = $role->permissions->groupBy('module_name');
                        @endphp
                        <table class="table table-boarder">
                            <caption hidden>
                                Permissions
                            </caption>
                            @foreach($modules as $moduleName => $permissions)
                                <tr> <th><b>{{$moduleName}}</b></th></tr>
                                    <tr>
                                    @foreach($permissions as $permission)
                                        <td>{{$permission->sub_module_name}}</td>
                                    @endforeach
                                    <tr>
                            @endforeach
                        </table>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>
@endsection

