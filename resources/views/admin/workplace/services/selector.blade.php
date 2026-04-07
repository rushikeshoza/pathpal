@extends('admin.layouts.main')
@php
    $title = 'My Services';
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted mb-0">Select a workplace to manage its services.</p>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification')

            <form method="get" action="#">
                <div
                    id="workplace-services-selector-config"
                    class="d-none"
                    data-index-url-template="{{
                        route('admin.workplaces.my-services.index', [
                            'workplaceUuid' => '__WORKPLACE_UUID__',
                        ])
                    }}"
                ></div>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="workplace_id">
                            Workplace <span class="text-danger">*</span>
                        </label>
                        <select id="workplace_id" class="form-select" required>
                            <option value="">Select workplace</option>
                            @foreach ($workplaces as $workplace)
                                <option value="{{ (string) $workplace['uuid'] }}">{{ $workplace['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <button id="go-btn" type="button" class="btn btn-gray-800">
                            Go
                        </button>
                        <a href="{{ route('admin.workplaces.index') }}" class="btn btn-secondary ms-1">
                            Back
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const select = document.getElementById('workplace_id');
            const btn = document.getElementById('go-btn');
            const config = document.getElementById('workplace-services-selector-config');
            if (!select || !btn || !config) {
                return;
            }
            const template = config.dataset.indexUrlTemplate || '';
            btn.addEventListener('click', () => {
                const id = String(select.value || '').trim();
                if (!id) {
                    select.focus();
                    return;
                }
                if (template === '') {
                    return;
                }
                window.location.href = template.replace('__WORKPLACE_UUID__', encodeURIComponent(id));
            });
        })();
    </script>
@endpush
