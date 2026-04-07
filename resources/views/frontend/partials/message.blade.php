@php
$type = session('success') ? 'success' : (session('error') ? 'error' : (session('info') ? 'info' : null));
$message = session($type);
@endphp

@if($type)
<div class="alert alert--{{ $type }} flash-alert" id="{{ $type }}-flash-alert" @if(
    session('auto_dismiss') || ($auto_dismiss??false)
    )
    data-auto-dismiss="true" @endif>
    <div class="alert__icon">
        <i class="{{ $type === 'success' ? 'icon-Verified' : ($type === 'error' ? 'icon-close' : 'icon-Info') }}"></i>
    </div>
    <div class="alert__content">
        {!! $message !!}
    </div>
    <button class="alert__close" onclick="document.getElementById('{{ $type }}-flash-alert').remove();">
        <i class="icon-Close"></i>
    </button>
</div>
@if(session('unverified_email'))
<form id="resendForm" action="{{ route('frontend.email.verification.resend') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="email" value="{{ session('unverified_email') }}">
</form>
@endif
@endif
