@extends('frontend.layouts.app', ['customLayout' => true])

@section('title', 'Conversations')

@php
    $authUser = auth()->user();

    $resolveName = static function ($user): string {
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        $fallbackName = $user->name ?? ('User ' . $user->id);

        return $fullName !== '' ? $fullName : $fallbackName;
    };

    $resolveAvatar = static function ($user): ?string {
        $photoPath = optional(
            $user->photos?->firstWhere('is_profile_picture', true)
            ?? $user->photos?->first()
        )->path;
        $avatar = is_string($photoPath) && $photoPath !== '' ? $photoPath : ($user->avatar ?? null);

        if (! is_string($avatar) || $avatar === '') {
            return null;
        }

        if (
            str_starts_with($avatar, 'http://')
            || str_starts_with($avatar, 'https://')
            || str_starts_with($avatar, '/')
        ) {
            return $avatar;
        }

        return asset('storage/' . ltrim($avatar, '/'));
    };

    $resolveInitials = static function (string $name): string {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'PP';
    };

    $threads = $users->map(function ($user) use (
        $latestMessages,
        $resolveAvatar,
        $resolveInitials,
        $resolveName,
        $otherUser,
        $unreadCounts,
    ) {
        $threadName = $resolveName($user);
        $latestMessage = $latestMessages->get($user->id);
        $preview = 'Start a conversation';

        if ($latestMessage) {
            $preview = ! empty($latestMessage->attachments)
                ? 'Photo attachment'
                : trim((string) ($latestMessage->body ?? ''));
        }

        if ($preview === '') {
            $preview = 'Start a conversation';
        }

        return [
            'id' => (int) $user->id,
            'name' => $threadName,
            'avatar_url' => $resolveAvatar($user),
            'initials' => $resolveInitials($threadName),
            'preview' => $preview,
            'time_label' => $latestMessage?->created_at?->diffForHumans() ?? '',
            'unread_count' => (int) ($unreadCounts[$user->id] ?? 0),
            'is_active' => (int) $user->id === (int) $otherUser->id,
            'url' => url('/dm/' . $user->id),
        ];
    })->values()->all();

    $selectedUser = collect($threads)->firstWhere('id', (int) $otherUser->id);

    if (! $selectedUser) {
        $fallbackName = $resolveName($otherUser);
        $selectedUser = [
            'id' => (int) $otherUser->id,
            'name' => $fallbackName,
            'avatar_url' => $resolveAvatar($otherUser),
            'initials' => $resolveInitials($fallbackName),
            'preview' => '',
            'time_label' => '',
            'unread_count' => 0,
            'is_active' => true,
            'url' => url('/dm/' . $otherUser->id),
        ];
    }

    $messageItems = $messages->map(function ($message) use ($authUser, $resolveName) {
        $sender = $message->sender;
        $senderName = $sender ? $resolveName($sender) : 'User';
        $createdAt = $message->created_at;

        return [
            'id' => (int) $message->id,
            'body' => (string) ($message->body ?? ''),
            'sender_id' => (int) $message->sender_id,
            'sender_name' => $senderName,
            'receiver_id' => (int) $message->receiver_id,
            'is_mine' => (int) $message->sender_id === (int) $authUser->id,
            'time_label' => $createdAt?->format('g:i A') ?? '',
            'date_label' => $createdAt?->isToday() ? 'Today' : ($createdAt?->format('M j, Y') ?? ''),
            'attachments' => collect($message->attachments ?? [])
                ->map(function (array $attachment): array {
                    return [
                        'url' => $attachment['url'] ?? '#',
                        'name' => $attachment['name'] ?? 'Attachment',
                        'is_image' => (bool) ($attachment['is_image'] ?? false),
                    ];
                })
                ->values()
                ->all(),
        ];
    })->values()->all();

    $bootstrap = [
        'authUserId' => (int) $authUser->id,
        'selectedUserId' => (int) $selectedUser['id'],
        'routes' => [
            'showPattern' => url('/dm/__USER__'),
            'latestPattern' => url('/dm/__USER__/latest'),
            'send' => url('/dm/send'),
            'seen' => url('/dm/seen'),
            'unread' => url('/dm/unread/count'),
        ],
        'emptyState' => [
            'message' => 'Start a conversation with a new match in \u2018Recent Community Queue\u2019',
            'buttonText' => 'View New Connections',
            'buttonUrl' => route('frontend.community.connections'),
        ],
        'threads' => $threads,
        'selectedUser' => $selectedUser,
        'messages' => $messageItems,
    ];
@endphp


@section('content')
<div class="home conversations-layout">
    <div class="home__body">
        <x-frontend::community-sidebar />

        <main id="main-content" class="conversations-main" role="main">
            <div class="conversations-shell" id="conversation-app">
                @include('frontend.chat.partials.chat-list', ['threads' => $threads])
                @include('frontend.chat.partials.chat-window', [
                    'selectedUser' => $selectedUser,
                    'messages' => $messageItems,
                    'hasThreads' => count($threads) > 0,
                ])
            </div>
        </main>
    </div>
</div>

<script id="conversation-bootstrap" type="application/json">@json($bootstrap)</script>
@endsection

@push('scripts')
@vite(['resources/js/frontend/chat.js'])
@endpush
