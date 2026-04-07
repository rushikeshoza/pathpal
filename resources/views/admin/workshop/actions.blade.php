@canany([
    $permissionSlugs['workshops']['update'],
    $permissionSlugs['workshops']['cancel'],
    $permissionSlugs['workshops']['delete'],
    $permissionSlugs['workshops']['view-bookings'],
    $permissionSlugs['workshops']['upload-recording']
])
@php
    $utcTz = config('app.defaults.utc_timezone', 'UTC');
    $nowUtc = \Carbon\Carbon::now($utcTz);
    $currentStatus = (string) request()->get('status', 'upcoming');
    $canUploadRecording = $workshop->end_time !== null
        && $workshop->end_time->copy()->setTimezone($utcTz)->lt($nowUtc)
        && empty($workshop->recording_uploaded_at)
        && empty($workshop->pre_recorded_video_path);
@endphp
@php
    $canEditAndCancel = $currentStatus === 'upcoming';
@endphp
<div class="btn-group">
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-gear"></i>
        </button>
        <ul class="dropdown-menu">
            @if ($canEditAndCancel)
                @can($permissionSlugs['workshops']['update'])
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('admin.workshops.edit', [
                               'workshopId' => $workshop->id,
                               'status' => $currentStatus,
                           ]) }}">
                            {{ trans('workshop.actions.edit') }}
                        </a>
                    </li>
                @endcan
            @endif
            @can($permissionSlugs['workshops']['view-bookings'])
                <li>
                    <a class="dropdown-item"
                       href="{{ route('admin.workshops.bookings', [
                           'workshopId' => $workshop->id,
                           'status' => $currentStatus,
                       ]) }}">
                        {{ trans('workshop.actions.view_bookings') }}
                    </a>
                </li>
            @endcan
            @can($permissionSlugs['workshops']['upload-recording'])
                @if ($canUploadRecording)
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.workshops.recording', [
                            'workshopId' => $workshop->id,
                            'status' => $currentStatus,
                        ]) }}">
                            {{ trans('workshop.actions.upload_recording') }}
                        </a>
                    </li>
                @endif
            @endcan
            @if ($canEditAndCancel)
                @can($permissionSlugs['workshops']['cancel'])
                    <li>
                        <form method="POST"
                            action="{{ route('admin.workshops.cancel', $workshop->id) }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                {{ trans('workshop.actions.cancel') }}
                            </button>
                        </form>
                    </li>
                @endcan
            @endif
            @can($permissionSlugs['workshops']['delete'])
                <li>
                    @php
                        $bookingCount = (int) ($workshop->participant_count ?? 0);
                    @endphp
                    @if ($bookingCount > 0)
                        <button
                            type="button"
                            class="dropdown-item js-workshop-delete-blocked"
                            data-message="{{ trans('workshop.messages.delete_blocked_has_bookings') }}"
                        >
                            {{ trans('workshop.actions.delete') }}
                        </button>
                    @else
                        <form method="POST"
                            action="{{ route('admin.workshops.delete', $workshop->id) }}"
                            class="js-workshop-delete-form"
                            data-confirm-message="{{ trans('common.delete_confirmation_text') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item">
                                {{ trans('workshop.actions.delete') }}
                            </button>
                        </form>
                    @endif
                </li>
            @endcan
        </ul>
    </div>
</div>
@else
    {{ '-' }}
@endcanany
