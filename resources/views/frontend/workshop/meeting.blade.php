@extends('frontend.layouts.app')

@php
    $customLayout = true;
    $noHeader = true;
    $userName = auth()->user()->name ?? 'User';
    $initials = collect(explode(' ', $userName))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->join('');
@endphp

@push('styles')
<style>@layer zoom;</style>
<link id="zoom-bootstrap-css" rel="stylesheet" href="https://source.zoom.us/5.1.4/css/bootstrap.css" onload="this.sheet.disabled=false">
<link rel="stylesheet" href="https://source.zoom.us/5.1.4/css/react-select.css">
<style>
    @layer zoom {}

    html, body {
        margin: 0; padding: 0; overflow: hidden; height: 100%;
    }

    .meeting-page {
        display: flex; flex-direction: column; height: 100vh; background: #1a1a1a;
    }

    .meeting-canvas {
        flex: 1; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #000;
    }

    #meetingSDKElement {
        width: 100% !important; height: 100% !important; position: absolute; top: 0; left: 0;
    }

    /* ── Redesigned Overlays ── */
    .meeting-overlay {
        position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
        z-index: 500; background: #242424; color: #fff; text-align: center; padding: 24px; transition: opacity 0.3s ease;
    }

    .meeting-overlay.is-hidden { opacity: 0; pointer-events: none; display: none !important; }

    /* Initials Badge */
    .meeting-user-badge {
        width: 100px; height: 100px; border-radius: 50%; background: #0070f3; color: #fff;
        display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 600;
        margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .meeting-overlay__title { font-size: 1.25rem; font-weight: 500; color: #fff; margin-bottom: 8px; }

    /* Bottom Toolbar Mockup */
    .meeting-bottom-bar {
        position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%);
        background: rgba(30, 30, 30, 0.6); padding: 10px 20px; border-radius: 40px;
        display: flex; gap: 16px; align-items: center; backdrop-filter: blur(8px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1);
    }

    .meeting-icon-btn {
        width: 40px; height: 40px; border-radius: 50%; border: none; background: rgba(60, 60, 60, 0.8); color: #fff;
        display: flex; align-items: center; justify-content: center; cursor: default; transition: all 0.2s;
    }
    .meeting-icon-btn--red { background: #ea4335; cursor: pointer; }
    .meeting-icon-btn--red:hover { background: #d93025; transform: scale(1.05); }

    .meeting-icon-btn svg { width: 20px; height: 20px; }

    /* Waiting Room Specific */
    .meeting-wait-icon { margin-bottom: 24px; animation: pulse 2s infinite; }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    /* Error card */
    .meeting-error-card { background: #1a1a1a; border: 1px solid #333; border-radius: 16px; padding: 40px; max-width: 400px; }
    .btn--back { background: #7230da; color: #fff; border: none; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block; cursor: pointer; }

    .btn-workshop {
        padding: 10px 24px; border-radius: 40px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s;
    }
    .btn-workshop--primary { background: #7230da; color: #fff; }
    .btn-workshop--primary:hover { background: #6025bc; transform: translateY(-1px); }

    .btn-workshop--outline-danger {
        background: transparent; color: #ea4335; border: 1px solid rgba(234, 67, 53, 0.4);
    }
    .btn-workshop--outline-danger:hover {
        background: rgba(234, 67, 53, 0.1); border-color: #ea4335; transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="meeting-page" id="meeting-viewport">

    {{-- ── Redesigned 'Joining' Overlay (Mocking Zoom UI) ── --}}
    <div class="meeting-overlay" id="meeting-loader">
        <div class="meeting-user-badge">{{ $initials }}</div>
        <p class="meeting-overlay__title">Joining workshop now...</p>

        <div class="meeting-bottom-bar">
            <button type="button" class="meeting-icon-btn meeting-icon-btn--red" id="meeting-loader-exit-btn" title="Cancel join">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.42 19.42 0 0 1-3.33-2.67m-2.67-3.34a19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91"/></svg>
            </button>
        </div>
    </div>

    {{-- ── Redesigned 'Waiting' Overlay ── --}}
    <div class="meeting-overlay is-hidden" id="meeting-waiting">
        <div class="meeting-user-badge" style="background: #4d4d4d;">
            <svg style="width:40px; height:40px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <p class="meeting-overlay__title" id="meeting-waiting-title">Waiting for the host...</p>
        <p style="color:#aaa; font-size:14px; margin-bottom: 24px;">The session will start briefly once the host joins.</p>

        <div class="meeting-bottom-bar">
            <button type="button" class="meeting-icon-btn meeting-icon-btn--red" id="meeting-exit-btn" title="Exit session">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.42 19.42 0 0 1-3.33-2.67m-2.67-3.34a19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91"/></svg>
            </button>
        </div>
    </div>

    {{-- ── Error Overlay ── --}}
    <div class="meeting-overlay is-hidden" id="meeting-error-container">
        <div class="meeting-error-card">
            <h2 style="color:#ff6b6b; margin-bottom:12px;">Unable to Join</h2>
            <p id="meeting-error-message" style="color:#aaa; margin-bottom:24px;">Unable to join the session. Please try again.</p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button type="button" id="meeting-error-retry-btn" class="btn--back" style="background: #333; cursor: pointer;">Try Again</button>
                <a href="{{ route('frontend.workshops.index') }}" class="btn--back">Back to Workshops</a>
            </div>
        </div>
    </div>

    <div class="meeting-canvas">
        @if(isset($videoUrl) && $videoUrl)
            <div id="video-player-container" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #000;">
                <video id="workshop-video" controls autoplay controlsList="nodownload" style="max-width: 100%; max-height: 100%;">
                    <source src="{{ $videoUrl }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        @else
            <div id="meetingSDKElement"></div>
        @endif
    </div>

</div>

@if(request()->query('show_review') == '1')
    <x-workshop-review-popup :workshop="$workshop" source="meeting" :return-url="$returnUrl ?? null" />
@endif

<div id="zoom-payload" data-uuid="{{ $uuid }}" data-video-mode="{{ isset($videoUrl) && $videoUrl ? 'true' : 'false' }}" style="display:none;"></div>
@endsection

@push('scripts')
    <script src="https://source.zoom.us/5.1.4/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/5.1.4/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/5.1.4/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/5.1.4/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/5.1.4/lib/vendor/lodash.min.js"></script>
    <script src="https://source.zoom.us/5.1.4/zoom-meeting-embedded-5.1.4.min.js"></script>
    @vite(['resources/js/frontend/workshop-meeting.js'])
@endpush
