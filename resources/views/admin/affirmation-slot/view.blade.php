@extends('admin.layouts.main')

@php
    $title = trans('common.view_title', ['module' => trans('affirmationSlot.module_name')]);
    $slotTypeLabel = match ($slot->slot_type) {
        'PRE_RECORDED' => trans('affirmationSlot.slot_type_pre_recorded'),
        'LIVE' => trans('affirmationSlot.slot_type_live'),
        default => $slot->slot_type !== null ? (string) $slot->slot_type : '-',
    };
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
            <a
                class="btn btn-primary"
                href="{{ route('admin.affirmation-slots.index') }}"
                role="button"
            >
                <i class="bi bi-arrow-left"></i>
            </a>

            <table
                class="table table-centered table-nowrap mb-0
                    table-striped border-2 table-bordered table-responsive mt-4"
            >
                <caption hidden>
                    {{ trans('affirmationSlot.module_name') }}
                </caption>
                <tbody>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmationSlot.slot_id') }}:</b></th>
                        <td>{{ $slot->uuid }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.type') }}:</b></th>
                        <td>{{ $slot->affirmation !== null ? $slot->affirmation->type : '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.title') }}:</b></th>
                        <td>{{ $slot->affirmation !== null ? $slot->affirmation->title : '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmationSlot.slot_type') }}:</b></th>
                        <td>{{ $slotTypeLabel }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmationSlot.start_time') }}:</b></th>
                        <td>{{ $formattedStart }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmationSlot.end_time') }}:</b></th>
                        <td>{{ $formattedEnd }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmationSlot.duration_minutes') }}:</b></th>
                        <td>{{ $slot->duration_minutes !== null ? (string) $slot->duration_minutes : '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.timezone') }}:</b></th>
                        <td>{{ $slot->timezone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('common.status') }}:</b></th>
                        <td>{{ $slot->status !== null ? (string) $slot->status : '-' }}</td>
                    </tr>
                    @if ($slot->slot_type === 'PRE_RECORDED' && $videoUrl !== null)
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.video_url') }}:</b></th>
                            <td>
                                <video
                                    class="w-100"
                                    controls
                                    style="max-width: 480px;"
                                >
                                    <source src="{{ $videoUrl }}" type="video/mp4">
                                </video>
                            </td>
                        </tr>
                    @elseif ($slot->slot_type === 'PRE_RECORDED')
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.video_url') }}:</b></th>
                            <td>-</td>
                        </tr>
                    @endif
                    @if ($slot->slot_type === 'LIVE')
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.zoom_or_live_url') }}:</b></th>
                            <td>
                                @if (!empty($slot->live_meeting_url))
                                    <a
                                        href="{{ $slot->live_meeting_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        {{ $slot->live_meeting_url }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.zoom_meeting_id_label') }}:</b></th>
                            <td>{{ $slot->zoom_meeting_id ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.zoom_host_url') }}:</b></th>
                            <td>
                                @if (!empty($slot->zoom_host_url))
                                    <a
                                        href="{{ $slot->zoom_host_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        {{ $slot->zoom_host_url }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><b>{{ trans('affirmationSlot.zoom_password') }}:</b></th>
                            <td>{{ $slot->zoom_password ?: '-' }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
