@extends('frontend.layouts.main')

@section('title', 'KYC Information')

@section('content')
<div class="container" style="padding: 50px;">
    <h1>KYC Information</h1>
    <p>KYC details and verification steps go here.</p>
    <form action="{{ route('frontend.kyc.complete') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary" id="continueBtn">Continue</button>
    </form>
</div>
@endsection
