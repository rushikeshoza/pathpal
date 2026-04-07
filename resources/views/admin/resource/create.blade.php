@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('resources.module_name')]);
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
            @include('admin.layouts.partials.notification')
            <div
                id="client-error-resource-form"
                class="alert alert-danger d-none mb-3"
                role="alert"
            ></div>
            <form
                method="post"
                id="resource-form"
                action="{{ route('admin.resources.store') }}"
                enctype="multipart/form-data"
                novalidate
            >
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="category_id">{{ trans('resources.category') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                        >
                            <option value="">{{ trans('resources.select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('category_id') === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div
                            id="client-error-category_id"
                            class="invalid-feedback d-none"
                            role="alert"
                        ></div>
                    </div>
                    <div class="col-6">
                        <label for="section_id">{{ trans('resources.section') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select
                            id="section_id"
                            name="section_id"
                            class="form-select @error('section_id') is-invalid @enderror"
                        >
                            <option value="">{{ trans('resources.select_section') }}</option>
                        </select>
                        @error('section_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div
                            id="client-error-section_id"
                            class="invalid-feedback d-none"
                            role="alert"
                        ></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="resource_type_display">{{ trans('resources.resource_type') }}</label>
                        <input id="resource_type_display" type="text" class="form-control" value="" readonly>
                    </div>
                </div>

                <div class="row mb-3" id="common-resource-fields">
                    <div class="col-6">
                        <label for="title">{{ trans('resources.name') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="{{ trans('resources.name') }}"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div
                            id="client-error-title"
                            class="invalid-feedback d-none"
                            role="alert"
                        ></div>
                    </div>
                    <div class="col-6">
                        <label for="display_image">{{ trans('resources.display_image') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="display_image"
                            name="display_image"
                            type="file"
                            class="form-control @error('display_image') is-invalid @enderror"
                            accept="image/*"
                            required
                        >
                        <input
                            type="hidden"
                            id="display_image_uploaded_path"
                            name="display_image_uploaded_path"
                            value="{{ old('display_image_uploaded_path') }}"
                        >
                        @error('display_image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div
                            id="client-error-display_image"
                            class="invalid-feedback d-none"
                            role="alert"
                        ></div>
                    </div>
                </div>

                <div id="audio-video-fields" class="d-none">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="audio_2_min">{{ trans('resources.audio_2_min') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="audio_2_min"
                                name="audio_2_min"
                                type="file"
                                class="form-control @error('audio_2_min') is-invalid @enderror"
                                accept=".mp3,.wav"
                                required
                            >
                            <input
                                type="hidden"
                                id="audio_2_min_uploaded_path"
                                name="audio_2_min_uploaded_path"
                                value="{{ old('audio_2_min_uploaded_path') }}"
                            >
                            @error('audio_2_min')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-audio_2_min"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                        <div class="col-6">
                            <label for="audio_5_min">{{ trans('resources.audio_5_min') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="audio_5_min"
                                name="audio_5_min"
                                type="file"
                                class="form-control @error('audio_5_min') is-invalid @enderror"
                                accept=".mp3,.wav"
                                required
                            >
                            <input
                                type="hidden"
                                id="audio_5_min_uploaded_path"
                                name="audio_5_min_uploaded_path"
                                value="{{ old('audio_5_min_uploaded_path') }}"
                            >
                            @error('audio_5_min')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-audio_5_min"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="audio_10_min">{{ trans('resources.audio_10_min') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="audio_10_min"
                                name="audio_10_min"
                                type="file"
                                class="form-control @error('audio_10_min') is-invalid @enderror"
                                accept=".mp3,.wav"
                                required
                            >
                            <input
                                type="hidden"
                                id="audio_10_min_uploaded_path"
                                name="audio_10_min_uploaded_path"
                                value="{{ old('audio_10_min_uploaded_path') }}"
                            >
                            @error('audio_10_min')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-audio_10_min"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                        <div class="col-6">
                            <label for="resource_video_id">{{ trans('resources.video_option') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select
                                id="resource_video_id"
                                name="resource_video_id"
                                class="form-select @error('resource_video_id') is-invalid @enderror"
                                required
                            >
                                <option value="">{{ trans('resources.select_video_option') }}</option>
                                @foreach ($videoOptions as $videoOption)
                                    <option value="{{ $videoOption->id }}"
                                        @selected((int) old('resource_video_id') === $videoOption->id)>
                                        {{ $videoOption->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('resource_video_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-resource_video_id"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                </div>

                <div id="pdf-fields" class="d-none">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="pdf_file">{{ trans('resources.pdf_file') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="pdf_file"
                                name="pdf_file"
                                type="file"
                                class="form-control @error('pdf_file') is-invalid @enderror"
                                accept=".pdf"
                                required
                            >
                            <input
                                type="hidden"
                                id="pdf_file_uploaded_path"
                                name="pdf_file_uploaded_path"
                                value="{{ old('pdf_file_uploaded_path') }}"
                            >
                            @error('pdf_file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-pdf_file"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                </div>

                <div id="content-fields" class="d-none">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="content_created_date">{{ trans('resources.content_created_date') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="content_created_date"
                                name="content_created_date"
                                type="date"
                                value="{{ old('content_created_date') }}"
                                class="form-control @error('content_created_date') is-invalid @enderror"
                                required
                            >
                            @error('content_created_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-content_created_date"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="content_text">{{ trans('resources.content_text') }}
                                <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="content_text"
                                name="content_text"
                                class="form-control ckeditor @error('content_text') is-invalid @enderror"
                                required
                            >{{ old('content_text') }}</textarea>
                            @error('content_text')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-content_text"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                </div>

                <div id="workshop-fields" class="d-none">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="workshop_id">{{ trans('resources.past_workshop') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select
                                id="workshop_id"
                                name="workshop_id"
                                class="form-select @error('workshop_id') is-invalid @enderror"
                            >
                                <option value="">{{ trans('resources.select_workshop') }}</option>
                                @foreach ($workshops as $workshop)
                                    <option
                                        value="{{ $workshop->id }}"
                                        data-title="{{ $workshop->title }}"
                                        data-image="{{ $workshop->workshop_image_path }}"
                                        @selected((int) old('workshop_id') === $workshop->id)
                                    >
                                        {{ $workshop->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('workshop_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div
                                id="client-error-workshop_id"
                                class="invalid-feedback d-none"
                                role="alert"
                            ></div>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.resources.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@php
    $sectionOptions = $sections
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'category_id' => $item->category_id,
                'resource_type' => $item->resource_type,
            ];
        })
        ->values();
@endphp

@push('scripts')
    @vite(['resources/js/admin/ckeditor.js'])
    <script>
        const sectionOptions = @json($sectionOptions);
        @php
            $typeLabelsData = $resourceTypes ?? [
                'AUDIO_VIDEO' => trans('resourceSection.types.audio_video'),
                'PDF' => trans('resourceSection.types.pdf'),
                'CONTENT' => trans('resourceSection.types.content'),
                'WORKSHOP' => trans('resourceSection.types.workshop'),
            ];
        @endphp
        const typeLabels = @json($typeLabelsData);
        const sectionPlaceholder = @json(trans('resources.select_section'));
        const chunkUploadUrl = @json($chunkUploadUrl ?? route('admin.resources.upload-chunk'));
        const chunkSizeBytes = @json($chunkSizeBytes ?? (5 * 1024 * 1024));
        const chunkUploadError = @json(trans('resources.validation.chunk_upload_failed'));
        const resourceClientValidationMessages = {
            category: @json(trans('resources.validation.category_required')),
            section: @json(trans('resources.validation.section_required')),
            title: @json(trans('resources.validation.title_required')),
            displayImage: @json(trans('resources.validation.display_image_required')),
            displayImageInvalid: @json(trans('resources.validation.display_image_invalid')),
            pdf: @json(trans('resources.validation.pdf_required')),
            pdfInvalid: @json(trans('resources.validation.pdf_invalid')),
            audio2: @json(trans('resources.validation.audio_2_required')),
            audio5: @json(trans('resources.validation.audio_5_required')),
            audio10: @json(trans('resources.validation.audio_10_required')),
            audioInvalid: @json(trans('resources.validation.audio_invalid')),
            video: @json(trans('resources.validation.video_option_required')),
            contentDate: @json(trans('resources.validation.content_date_required')),
            contentText: @json(trans('resources.validation.content_text_required')),
            workshop: @json(trans('resources.validation.workshop_required')),
        };
        const resourceClientFieldIds = [
            'category_id',
            'section_id',
            'title',
            'display_image',
            'pdf_file',
            'audio_2_min',
            'audio_5_min',
            'audio_10_min',
            'resource_video_id',
            'content_created_date',
            'content_text',
            'workshop_id',
        ];
        const form = document.getElementById('resource-form');
        const sectionOptionsById = sectionOptions.reduce((acc, item) => {
            acc[Number(item.id)] = item;
            return acc;
        }, {});

        function normalizeResourceType(value) {
            return String(value || '')
                .trim()
                .replace(/[\/\s-]+/g, '_')
                .toUpperCase();
        }
        function renderSections() {
            const categoryId = Number(document.getElementById('category_id').value || 0);
            const sectionSelect = document.getElementById('section_id');
            const previous = Number(sectionSelect.dataset.selected || sectionSelect.value || 0);
            sectionSelect.innerHTML = `<option value="">${sectionPlaceholder}</option>`;
            const filtered = sectionOptions.filter(item => Number(item.category_id) === categoryId);
            filtered.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                option.dataset.resourceType = item.resource_type;
                if (previous === item.id) {
                    option.selected = true;
                }
                sectionSelect.appendChild(option);
                });
            handleSectionTypeUI();
            }
        function handleSectionTypeUI() {
            const sectionSelect = document.getElementById('section_id');
        const selectedSectionId = Number(sectionSelect.value || 0);
        const selectedSection = sectionOptionsById[selectedSectionId] || null;
        const resourceType = normalizeResourceType(selectedSection?.resource_type);
                document.getElementById('resource_type_display').value = typeLabels[resourceType] || '';
            document.getElementById('audio-video-fields').classList.toggle('d-none', resourceType !== 'AUDIO_VIDEO');
            document.getElementById('pdf-fields').classList.toggle('d-none', resourceType !== 'PDF');
            document.getElementById('content-fields').classList.toggle('d-none', resourceType !== 'CONTENT');
            document.getElementById('workshop-fields').classList.toggle('d-none', resourceType !== 'WORKSHOP');
            }
        function syncWorkshopData() {
            const workshopSelect = document.getElementById('workshop_id');
            const selected = workshopSelect.options[workshopSelect.selectedIndex];
                if (!selected) return;
            const titleInput = document.getElementById('title');
            if (selected.dataset.title) {
                titleInput.value = selected.dataset.title;
            }
            }
        document.getElementById('category_id').addEventListener('change', renderSections);
        document.getElementById('section_id').addEventListener('change', handleSectionTypeUI);
            document.getElementById('workshop_id').addEventListener('change', syncWorkshopData);
        document.getElementById('section_id').dataset.selected = @json((int) old('section_id'));
        renderSections();
        syncWorkshopData();

        // Clear stale invalid state for selects (validate specific elements only).
        const chunkFileMap = [
            { inputId: 'display_image', hiddenId: 'display_image_uploaded_path', target: 'image' },
            { inputId: 'audio_2_min', hiddenId: 'audio_2_min_uploaded_path', target: 'audio' },
            { inputId: 'audio_5_min', hiddenId: 'audio_5_min_uploaded_path', target: 'audio' },
            { inputId: 'audio_10_min', hiddenId: 'audio_10_min_uploaded_path', target: 'audio' },
            { inputId: 'pdf_file', hiddenId: 'pdf_file_uploaded_path', target: 'pdf' },
        ];
        function isEmpty(value) {
            return String(value || '').trim() === '';
        }

        function clearResourceClientErrors() {
            const formBanner = document.getElementById('client-error-resource-form');
            if (formBanner) {
                formBanner.textContent = '';
                formBanner.classList.add('d-none');
            }
            resourceClientFieldIds.forEach((fieldId) => {
                const el = document.getElementById(fieldId);
                if (el) {
                    el.classList.remove('is-invalid');
                }
                const feedback = document.getElementById('client-error-' + fieldId);
                if (feedback) {
                    feedback.textContent = '';
                    feedback.classList.add('d-none');
                    feedback.classList.remove('d-block');
                }
            });
        }

        function showResourceClientFieldError(fieldId, message) {
            const el = document.getElementById(fieldId);
            if (el) {
                el.classList.add('is-invalid');
            }
            const feedback = document.getElementById('client-error-' + fieldId);
            if (feedback) {
                feedback.textContent = message;
                feedback.classList.remove('d-none');
                feedback.classList.add('d-block');
            }
        }

        chunkFileMap.forEach((item) => {
            const input = document.getElementById(item.inputId);
            if (!input) {
                return;
            }
            input.addEventListener('change', () => {
                if (input.classList.contains('is-invalid')) {
                    input.classList.remove('is-invalid');
                }
                const feedback = document.getElementById('client-error-' + item.inputId);
                if (feedback) {
                    feedback.textContent = '';
                    feedback.classList.add('d-none');
                    feedback.classList.remove('d-block');
                }
            });
        });

        function hasFileOrStagedPath(inputId, hiddenId) {
            const input = document.getElementById(inputId);
            const hidden = document.getElementById(hiddenId);
            const hasFile = input && input.files && input.files.length > 0;
            const hasPath = hidden && !isEmpty(hidden.value);
            return Boolean(hasFile || hasPath);
        }

        function fileExtensionLower(fileName) {
            const name = String(fileName || '');
            const idx = name.lastIndexOf('.');
            if (idx < 0) {
                return '';
            }
            return name.slice(idx + 1).toLowerCase();
        }

        function validateSelectedFileType(inputId, hiddenId, allowedExtensions, allowedMimePrefixes, message) {
            const input = document.getElementById(inputId);
            const hidden = document.getElementById(hiddenId);
            if (!input || !input.files || input.files.length === 0) {
                return true;
            }

            const file = input.files[0];
            const ext = fileExtensionLower(file?.name);
            const type = String(file?.type || '').toLowerCase();

            const extAllowed = allowedExtensions.includes(ext);
            const mimeAllowed = allowedMimePrefixes.length === 0
                ? true
                : allowedMimePrefixes.some(prefix => type.startsWith(prefix));

            // Some browsers (or files) provide empty mime type; fall back to extension.
            const ok = type === '' ? extAllowed : (extAllowed && mimeAllowed);
            if (ok) {
                return true;
            }

            if (hidden) {
                hidden.value = '';
            }
            showResourceClientFieldError(inputId, message);
            return false;
        }

        function resourceTypeFromUI() {
            const sectionSelect = document.getElementById('section_id');
            const sectionId = Number(sectionSelect?.value || 0);
            const selectedSection = sectionOptionsById[sectionId] || null;
            return normalizeResourceType(selectedSection?.resource_type);
        }

        function validateBeforeUpload() {
            clearResourceClientErrors();

            const errors = [];
            const categoryId = String(document.getElementById('category_id')?.value || '');
            const sectionId = String(document.getElementById('section_id')?.value || '');
            const title = String(document.getElementById('title')?.value || '');

            const hasValidDisplayImage = validateSelectedFileType(
                'display_image',
                'display_image_uploaded_path',
                ['jpg', 'jpeg', 'png', 'webp'],
                ['image/'],
                resourceClientValidationMessages.displayImageInvalid,
            );
            if (!hasValidDisplayImage) {
                errors.push({ fieldId: 'display_image',
                    message: resourceClientValidationMessages.displayImageInvalid });
            }

            if (isEmpty(categoryId)) {
                errors.push({
                    fieldId: 'category_id',
                    message: resourceClientValidationMessages.category,
                });
            }
            if (isEmpty(sectionId)) {
                errors.push({
                    fieldId: 'section_id',
                    message: resourceClientValidationMessages.section,
                });
            }
            if (isEmpty(title)) {
                errors.push({
                    fieldId: 'title',
                    message: resourceClientValidationMessages.title,
                });
            }
            if (!hasFileOrStagedPath('display_image', 'display_image_uploaded_path')) {
                errors.push({
                    fieldId: 'display_image',
                    message: resourceClientValidationMessages.displayImage,
                });
            }

            const type = resourceTypeFromUI();
            if (type === 'PDF') {
                const hasValidPdf = validateSelectedFileType(
                    'pdf_file',
                    'pdf_file_uploaded_path',
                    ['pdf'],
                    ['application/pdf'],
                    resourceClientValidationMessages.pdfInvalid,
                );
                if (!hasValidPdf) {
                    errors.push({ fieldId: 'pdf_file', message: resourceClientValidationMessages.pdfInvalid });
                }
                if (!hasFileOrStagedPath('pdf_file', 'pdf_file_uploaded_path')) {
                    errors.push({
                        fieldId: 'pdf_file',
                        message: resourceClientValidationMessages.pdf,
                    });
                }
            }
            if (type === 'AUDIO_VIDEO') {
                const video = document.getElementById('resource_video_id');
                const validA2 = validateSelectedFileType(
                    'audio_2_min',
                    'audio_2_min_uploaded_path',
                    ['mp3', 'wav'],
                    ['audio/'],
                    resourceClientValidationMessages.audioInvalid,
                );
                if (!validA2) {
                    errors.push({ fieldId: 'audio_2_min', message: resourceClientValidationMessages.audioInvalid });
                }
                const validA5 = validateSelectedFileType(
                    'audio_5_min',
                    'audio_5_min_uploaded_path',
                    ['mp3', 'wav'],
                    ['audio/'],
                    resourceClientValidationMessages.audioInvalid,
                );
                if (!validA5) {
                    errors.push({ fieldId: 'audio_5_min', message: resourceClientValidationMessages.audioInvalid });
                }
                const validA10 = validateSelectedFileType(
                    'audio_10_min',
                    'audio_10_min_uploaded_path',
                    ['mp3', 'wav'],
                    ['audio/'],
                    resourceClientValidationMessages.audioInvalid,
                );
                if (!validA10) {
                    errors.push({ fieldId: 'audio_10_min', message: resourceClientValidationMessages.audioInvalid });
                }
                if (!hasFileOrStagedPath('audio_2_min', 'audio_2_min_uploaded_path')) {
                    errors.push({
                        fieldId: 'audio_2_min',
                        message: resourceClientValidationMessages.audio2,
                    });
                }
                if (!hasFileOrStagedPath('audio_5_min', 'audio_5_min_uploaded_path')) {
                    errors.push({
                        fieldId: 'audio_5_min',
                        message: resourceClientValidationMessages.audio5,
                    });
                }
                if (!hasFileOrStagedPath('audio_10_min', 'audio_10_min_uploaded_path')) {
                    errors.push({
                        fieldId: 'audio_10_min',
                        message: resourceClientValidationMessages.audio10,
                    });
                }
                if (!video || isEmpty(video.value)) {
                    errors.push({
                        fieldId: 'resource_video_id',
                        message: resourceClientValidationMessages.video,
                    });
                }
            }
            if (type === 'CONTENT') {
                const created = document.getElementById('content_created_date');
                const text = document.getElementById('content_text');
                if (!created || isEmpty(created.value)) {
                    errors.push({
                        fieldId: 'content_created_date',
                        message: resourceClientValidationMessages.contentDate,
                    });
                }
                if (!text || isEmpty(text.value)) {
                    errors.push({
                        fieldId: 'content_text',
                        message: resourceClientValidationMessages.contentText,
                    });
                }
            }
            if (type === 'WORKSHOP') {
                const workshop = document.getElementById('workshop_id');
                if (!workshop || isEmpty(workshop.value)) {
                    errors.push({
                        fieldId: 'workshop_id',
                        message: resourceClientValidationMessages.workshop,
                    });
                }
            }

            errors.forEach((item) => {
                showResourceClientFieldError(item.fieldId, item.message);
            });
            if (errors.length > 0) {
                const firstEl = document.getElementById(errors[0].fieldId);
                if (firstEl && typeof firstEl.scrollIntoView === 'function') {
                    firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return false;
            }

            return true;
        }

        function chunkUploadErrorMessage(data) {
            if (data && typeof data.message === 'string' && data.message.trim() !== '') {
                return data.message;
            }
            if (data && data.errors && typeof data.errors === 'object') {
                const keys = Object.keys(data.errors);
                for (let i = 0; i < keys.length; i++) {
                    const arr = data.errors[keys[i]];
                    if (Array.isArray(arr) && arr[0]) {
                        return String(arr[0]);
                    }
                }
            }
            return chunkUploadError;
        }

        async function uploadFileInChunks(file, target) {
            const uploadId = (window.crypto && typeof window.crypto.randomUUID === 'function')
                ? window.crypto.randomUUID()
                : `${Date.now()}-${Math.random().toString(16).slice(2)}`;
            const totalChunks = Math.ceil(file.size / chunkSizeBytes);
            let uploadedPath = null;

            for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                const start = chunkIndex * chunkSizeBytes;
                const end = Math.min(start + chunkSizeBytes, file.size);
                const blob = file.slice(start, end);

                const formData = new FormData();
                formData.append('_token', @json(csrf_token()));
                formData.append('upload_id', uploadId);
                formData.append('chunk_index', String(chunkIndex));
                formData.append('total_chunks', String(totalChunks));
                formData.append('target', target);
                formData.append('original_name', file.name);
                formData.append('chunk', blob, file.name);

                const response = await fetch(chunkUploadUrl, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                const text = await response.text();
                let data = {};
                try {
                    data = text ? JSON.parse(text) : {};
                } catch (e) {
                    data = {};
                }
                if (!response.ok || !data.success) {
                    throw new Error(chunkUploadErrorMessage(data));
                }

                if (data.completed && data.path) {
                    uploadedPath = data.path;
                }
            }

            if (!uploadedPath) {
                throw new Error(chunkUploadError);
            }

            return uploadedPath;
        }

        async function processChunkUploads() {
            for (const fileItem of chunkFileMap) {
                const input = document.getElementById(fileItem.inputId);
                const hidden = document.getElementById(fileItem.hiddenId);
                if (!input || !hidden || !input.files || input.files.length === 0) {
                    continue;
                }

                const uploadedPath = await uploadFileInChunks(input.files[0], fileItem.target);
                hidden.value = uploadedPath;
            }
        }

        form.addEventListener('submit', async function (event) {
            if (form.dataset.submitting === '1') {
                return;
            }

            event.preventDefault();
            const submitButton = form.querySelector('button[type="submit"]');
            const oldLabel = submitButton ? submitButton.textContent : '';

            try {
                if (typeof window.syncCkeditorToTextarea === 'function') {
                    window.syncCkeditorToTextarea();
                }

                if (!validateBeforeUpload()) {
                    return;
                }

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = @json(trans('resources.validation.uploading'));
                }

                await processChunkUploads();
                chunkFileMap.forEach((fileItem) => {
                    const input = document.getElementById(fileItem.inputId);
                    const hidden = document.getElementById(fileItem.hiddenId);
                    if (!input || !hidden) {
                        return;
                    }
                    if (String(hidden.value || '').trim() === '') {
                        return;
                    }
                    // Keep filename visible in UI, but avoid re-sending the file with the final form submit.
                    input.removeAttribute('name');
                    input.required = false;
                });
                form.dataset.submitting = '1';
                form.submit();
            } catch (error) {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = oldLabel;
                }
                clearResourceClientErrors();
                const formBanner = document.getElementById('client-error-resource-form');
                if (formBanner) {
                    formBanner.textContent = error?.message || chunkUploadError;
                    formBanner.classList.remove('d-none');
                }
                if (formBanner && typeof formBanner.scrollIntoView === 'function') {
                    formBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
@endpush
