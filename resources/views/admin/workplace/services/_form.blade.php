@php
    $isEdit = isset($service) && is_array($service);
    $oldType = old('service_type', $isEdit ? ($service['service_type'] ?? '') : '');
    $oldType = is_string($oldType) ? $oldType : '';
@endphp

<div class="row mb-3">
    <div class="col-6">
        <label for="title">
            Service Title <span class="text-danger">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="255"
            value="{{ old('title', $isEdit ? ($service['title'] ?? '') : '') }}"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="Service title"
            required
        >
        @error('title')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-6">
        <label for="service_type">
            Service Type <span class="text-danger">*</span>
        </label>
        <select
            id="service_type"
            name="service_type"
            class="form-select @error('service_type') is-invalid @enderror"
            required
        >
            <option value="">Select type</option>
            @foreach ($types as $type)
                <option value="{{ $type }}" @selected($oldType === $type)>
                    {{ strtoupper($type) }}
                </option>
            @endforeach
        </select>
        @error('service_type')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3" id="url-fields">
    <div class="col-12">
        <label for="service_url">
            Service URL <span class="text-danger">*</span>
        </label>
        <input
            id="service_url"
            name="service_url"
            type="text"
            maxlength="2000"
            value="{{ old('service_url', $isEdit ? ($service['service_url'] ?? '') : '') }}"
            class="form-control @error('service_url') is-invalid @enderror"
            placeholder="https://example.com"
            autocomplete="url"
            inputmode="url"
        >
        @error('service_url')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3" id="content-fields">
    <div class="col-12">
        <label for="content_body">
            Content Body <span class="text-danger">*</span>
        </label>
        <textarea
            id="content_body"
            name="content_body"
            rows="5"
            maxlength="3000"
            data-maxlength="3000"
            class="form-control ckeditor @error('content_body') is-invalid @enderror"
            placeholder="Enter content"
        >{{ old('content_body', $isEdit ? ($service['content_body'] ?? '') : '') }}</textarea>
        <div class="form-text" id="content-body-max-hint">
            Max 3,000 characters.
        </div>
        @error('content_body')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3" id="csv-fields">
    <div class="col-12">
        <label for="csv_file">
            CSV File @if (! $isEdit)<span class="text-danger">*</span>@endif
        </label>
        <input
            id="csv_file"
            name="csv_file"
            type="file"
            accept=".csv,text/csv"
            class="form-control @error('csv_file') is-invalid @enderror"
        >
        @error('csv_file')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        @if ($isEdit && ! empty($service['csv_signed_url']) && ! empty($service['csv_file_name']))
            <div class="small mt-1">
                <a
                    href="{{ $service['csv_signed_url'] }}"
                    target="_blank"
                    rel="noopener"
                >
                    {{ $service['csv_file_name'] }}
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const typeEl = document.getElementById('service_type');
            const url = document.getElementById('url-fields');
            const content = document.getElementById('content-fields');
            const csv = document.getElementById('csv-fields');

            const apply = () => {
                const type = String(typeEl?.value || '').toLowerCase();
                if (url) { url.style.display = type === 'url' ? '' : 'none'; }
                if (content) { content.style.display = type === 'content' ? '' : 'none'; }
                if (csv) { csv.style.display = type === 'csv' ? '' : 'none'; }
            };

            if (typeEl) {
                typeEl.addEventListener('change', apply);
            }
            apply();
        })();
    </script>
@endpush

