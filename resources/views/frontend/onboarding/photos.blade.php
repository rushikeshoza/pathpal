@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile-bio-update.scss'])
@endpush

@section('title', 'Profile Photos')

@section('modals')
    {{-- Custom Alert/Confirm Modal --}}
    <div class="workshop-review-overlay workshop-review-overlay--signup alert-modal" id="customAlertModal">
        <div class="workshop-review-modal" role="dialog" aria-modal="true">
            <div class="workshop-review-modal__body">
                <span class="workshop-review-modal__close" id="customAlertClose">
                    <i class="icon-Close"></i>
                </span>
                <h2 class="workshop-review-modal__title" id="customAlertTitle">Alert</h2>
                <p class="workshop-review-modal__subtitle" id="customAlertMessage"></p>
                <div class="workshop-review-modal__buttons" id="customAlertButtons">
                    <button type="button" class="btn btn--secondary btn--full" id="customAlertOk">OK</button>
                    <button
                        type="button"
                        class="btn btn--secondary-outline btn--full is-hidden"
                        id="customAlertCancel"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="kyc kyc--connection-profile">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        @include('frontend.onboarding.partials.logo')

        <div class="connection-profile">
            <div class="connection-profile__container connection-profile__container--bio-update">
                @include('frontend.onboarding.partials.header', ['currentStep' => 3, 'showSkip' => true])

                <h1 class="connection-profile__title">
                    We’d love to know more about you.
                </h1>
                <p class="connection-profile__description">
                    It’s been really nice getting to know you :)
                </p>

                <div class="connection-profile__photos">
                    <p class="connection-profile__photos-title">Profile Photos</p>
                    <div class="connection-profile__photos-grid">
                        @for ($i = 1; $i <= 6; $i++)
                            @php
                                $photo = $photos->where('position', $i)->first();
                            @endphp
                            <div class="connection-profile__photo @if($photo) has-image @endif"
                                data-position="{{ $i }}">
                                <div class="connection-profile__photo-placeholder">
                                    @if($photo)
                                        <img src="{{ $photo->temporary_url }}" alt="Profile Photo">
                                    @endif
                                </div>
                                <div class="connection-profile__photo-add-wrap">
                                    <button type="button" class="connection-profile__photo-add">
                                        <i class="icon-Add"></i> Add
                                    </button>
                                </div>
                                <button type="button" class="btn btn--transparent connection-profile__photo-change-btn">
                                    <i class="icon-Add"></i> Change photo
                                </button>
                                @if($photo)
                                    <button type="button" class="btn btn--danger connection-profile__photo-delete-btn">
                                        <i class="icon-Close"></i>
                                    </button>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="upload-modal" id="uploadModal">
                    <div class="upload-modal__backdrop"></div>
                    <div class="upload-modal__content">
                        <div class="upload-modal__header">
                            <div class="upload-modal__header-content">
                                <h2 class="upload-modal__title">Upload files.</h2>
                                <button type="button" class="upload-modal__close" aria-label="Close">
                                    <i class="icon-Close"></i>
                                </button>
                            </div>
                            <p class="upload-modal__subtitle">Select and upload the files of your choice.</p>
                        </div>
                        <div class="upload-modal__dropzone" id="uploadDropzone">
                            <div class="upload-modal__dropzone-icon">
                                <i class="icon-Upload"></i>
                            </div>
                            <p class="upload-modal__dropzone-text">Choose a file or drag & drop it here.</p>
                            <p class="upload-modal__dropzone-hint">JPEG & PNG, up to 5MB.</p>
                            <button type="button" class="upload-modal__browse-btn">Browse File</button>
                        </div>
                        <div class="upload-modal__files" id="uploadModalFiles"></div>
                        <button type="button" class="upload-modal__continue-btn btn btn--primary is-hidden"
                            id="uploadModalContinue">Continue</button>
                        <input type="file" id="uploadModalInput" accept="image/jpeg,image/png"
                            style="display: none" multiple />
                    </div>
                </div>

                <div class="connection-profile__footer">
                    <a href="{{ route('frontend.onboarding.step3') }}" class="btn btn--primary btn--light btn--icon">
                        <i class="icon-back-arrow"></i> Go back</a>
                    <a href="{{ route('frontend.onboarding.get.started') }}" class="btn btn--primary btn--icon">
                        Continue<i class="icon-forward-arrow"></i></a>
                </div>
            </div>
        </div>
    </main>
</div>

{{-- Upload File Item Template --}}
<template id="uploadFileTemplate">
    <div class="upload-modal__file-item-row">
        <div class="upload-modal__file-item">
            <div class="upload-modal__file-item-icon">
                <img src="{{ Vite::asset('resources/images/upload-icon.svg') }}" alt="Upload Icon"
                    width="25" height="25">
                <span></span>
            </div>
            <div class="upload-modal__file-item-content">
                <p class="upload-modal__file-item-name"></p>
                <div class="upload-modal__file-item-info">
                    <span class="upload-modal__file-item-progress-text">0 KB of 0 KB</span> •
                    <span class="upload-modal__file-item-status">
                        <i class="icon-loading"></i> Uploading...
                    </span>
                </div>
            </div>
            <button type="button" class="upload-modal__file-item-close"><i class="icon-Close"></i></button>
            <i class="icon-Trash is-hidden"></i>
        </div>
        <div class="upload-modal__file-item-progress-container">
            <div class="upload-modal__file-item-progress-bar"></div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
    <script>
        window.PHOTO_STORE_URL = "{{ route('frontend.onboarding.profile.photos.store') }}";
        window.PHOTO_DELETE_URL = "{{ route('frontend.onboarding.profile.photos.delete') }}";
        window.CSRF_TOKEN = "{{ csrf_token() }}";
        window.INITIAL_AVAILABLE_SLOTS = @json($availableSlots);
    </script>
@endpush
