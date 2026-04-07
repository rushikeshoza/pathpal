@extends('frontend.layouts.app')

@push('styles')
    @vite(['resources/scss/frontend/pages/home.scss'])
@endpush

@section('title', $service->title)

@section('content')
<div class="get-started">
    <div class="get-started__header">
        <h1 class="get-started__title">{{ $service->title }}</h1>
    </div>

    <div class="get-started__content glass-effect">
        <div class="get-started__body prose">
            {!! $service->contentBody !!}
        </div>
    </div>
</div>
@endsection

