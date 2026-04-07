@extends('frontend.layouts.app', ['customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/conversations.scss'])
    @vite(['resources/scss/frontend/pages/dm-page.scss'])
    @vite(['resources/scss/frontend/pages/frontend-chat-dm.scss'])
    @vite(['resources/scss/frontend/pages/home.scss'])
    @vite(['resources/scss/frontend/components/sidebar-connection.scss'])
@endpush

@section('title', 'Conversations')

@php
    $authUser = auth()->user();
    $selectedConversationId = (int) optional($otherUser)->id;
    $attachmentService = app(\App\Services\DirectMessageAttachmentService::class);

    $resolveName = static function ($user): string {
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        $fallbackName = $user->name ?? ('User ' . $user->id);

        return $fullName !== '' ? $fullName : $fallbackName;
    };

    $resolveAvatar = static function ($user): ?string {
        $presignedUrl = $user->presigned_avatar;

        if ($presignedUrl) {
            return $presignedUrl;
        }

        $avatar = is_string($user->avatar) && $user->avatar !== '' ? $user->avatar : null;

        if (!is_string($avatar) || $avatar === '') {
            return null;
        }

        if (
            str_starts_with($avatar, 'http://') ||
            str_starts_with($avatar, 'https://') ||
            str_starts_with($avatar, '/')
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
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'PP';
    };

    $resolvePreview = static function ($message): string {
        if (!$message) {
            return 'Start a conversation';
        }

        $preview = !empty($message->attachments)
            ? 'Photo attachment'
            : trim((string) ($message->body ?? ''));

        return $preview !== '' ? $preview : 'Start a conversation';
    };

    $buildThread = static function (
        $user,
        string $name,
        ?string $avatarUrl,
        string $initials,
        string $preview,
        string $timeLabel,
        ?string $latestAtIso,
        int $unreadCount,
        bool $isActive,
    ): array {
        return [
            'id' => (int) $user->id,
            'uuid' => (string) $user->uuid,
            'name' => $name,
            'avatar_url' => $avatarUrl,
            'initials' => $initials,
            'preview' => $preview,
            'time_label' => $timeLabel,
            'latest_at_iso' => $latestAtIso,
            'unread_count' => $unreadCount,
            'is_active' => $isActive,
            'url' => route('frontend.community.conversations', ['conversation' => $user->uuid]),
        ];
    };

    $threads = $users->map(function ($user) use (
        $buildThread,
        $latestMessages,
        $resolveAvatar,
        $resolveInitials,
        $resolveName,
        $resolvePreview,
        $selectedConversationId,
        $unreadCounts,
    ) {
        $threadName = $resolveName($user);
        $latestMessage = $latestMessages->get($user->id);
        $avatarUrl = $resolveAvatar($user);
        $initials = $resolveInitials($threadName);

        return $buildThread(
            $user,
            $threadName,
            $avatarUrl,
            $initials,
            $resolvePreview($latestMessage),
            $latestMessage?->created_at?->diffForHumans() ?? '',
            $latestMessage?->created_at?->toIso8601String(),
            (int) ($unreadCounts[$user->id] ?? 0),
            (int) $user->id === $selectedConversationId,
        );
    })->values()->all();

    $selectedConversation = $selectedConversationId > 0
        ? collect($threads)->firstWhere('id', $selectedConversationId)
        : null;

    if (!$selectedConversation && $otherUser) {
        $fallbackName = $resolveName($otherUser);
        $selectedConversation = $buildThread(
            $otherUser,
            $fallbackName,
            $resolveAvatar($otherUser),
            $resolveInitials($fallbackName),
            '',
            '',
            null,
            app(\App\Services\DirectMessageService::class)->getUnreadCountForConversation($otherUser, $authUser),
            true,
        );
    }

    if ($selectedConversation) {
        $threads = collect($threads)
            ->reject(fn (array $thread): bool => (int) $thread['id'] === (int) $selectedConversation['id'])
            ->prepend($selectedConversation)
            ->values()
            ->all();
    }

    $messageItems = $messages->map(function ($message) use ($attachmentService, $authUser) {
        $createdAt = $message->created_at;
        $attachments = collect($message->attachments ?? [])
            ->map(function (array $attachment) use ($attachmentService): array {
                $mime = $attachment['mime'] ?? null;

                return array_merge($attachment, [
                    'is_image' => (bool) (
                        $attachment['is_image']
                        ?? (is_string($mime) && str_starts_with($mime, 'image/'))
                    ),
                    'url' => $attachmentService->buildTemporaryUrl($attachment),
                ]);
            })
            ->values()
            ->all();
        $payload = \App\DTO\DirectMessages\PrivateMessageData::fromModel(
            $message,
            $message->sender,
            $attachments,
        )->toArray();

        return [
            'id' => (int) $payload['id'],
            'body' => (string) $payload['body'],
            'sender_id' => (int) $payload['sender_id'],
            'receiver_id' => (int) $payload['receiver_id'],
            'created_at_iso' => $payload['created_at_iso'] ?? $createdAt?->toIso8601String(),
            'is_mine' => (int) $payload['sender_id'] === (int) $authUser->id,
            'time_label' => $createdAt?->format('g:i A') ?? '',
            'date_label' => $createdAt?->isToday() ? 'Today' : ($createdAt?->format('M j, Y') ?? ''),
            'attachments' => collect($payload['attachments'])->values()->all(),
        ];
    })->values()->all();

    $hasThreads = count($threads) > 0;
    $emptyState = $hasThreads
        ? [
            'title' => 'Conversations',
            'message' => 'Select a conversation to start chatting',
            'buttonText' => null,
            'buttonUrl' => null,
        ]
        : [
            'title' => 'Conversations',
            'message' => 'Create a connection to start a conversation',
            'buttonText' => 'View New Connections',
            'buttonUrl' => route('frontend.community.connections'),
        ];

    $bootstrap = [
        'authUserId' => (int) $authUser->id,
        'selectedUserId' => (int) ($selectedConversation['id'] ?? 0),
        'selectedUserUuid' => (string) ($selectedConversation['uuid'] ?? ''),
        'pageSize' => app(\App\Services\DirectMessageService::class)->getSidebarPageSize(),
        'messagePageSize' => app(\App\Services\DirectMessageService::class)->getMessagePageSize(),
        'maxFileSizeBytes' => (int) $maxFileSizeMb * 1024 * 1024,
        'hasMoreHistory' => $selectedConversation ? ($hasMoreHistory ?? false) : false,
        'hasMoreThreads' => $hasMoreThreads ?? false,
        'threads' => $threads,
        'selectedUser' => $selectedConversation,
        'messages' => $selectedConversation ? $messageItems : [],
        'emptyState' => $emptyState,
        'routes' => [
            'conversationIndex' => route('frontend.community.conversations'),
        ],
    ];
@endphp


@section('content')
    <div class="home dm-page">
        <div class="home__body">
        <div class="home__main-top">
          <div class="home__search-wrap">
            <span class="home__search-label" aria-hidden="true"><i class="icon-Search"></i></span>
            <input
                type="search"
                class="home__search"
                placeholder="Search"
                aria-label="Search conversations"
                data-conversation-search
            >
          </div>
          <div class="home__workshops-heading">
            <h1 class="home__greeting-title">Conversations</h1>
            <div class="home__workshops-heading-content">
              <p class="home__greeting-subtitle">Find your community. Start with a simple hello.</p>
            </div>
          </div>
        </div>

            <x-frontend::community.mobile-filters />

            <x-frontend::community.sidebar
                :conversations="$threads"
                :selectedConversationId="$selectedConversation['id'] ?? null"
                :conversationPageSize="8"
                :has-more-threads="$hasMoreThreads ?? false"
            />

            <main id="main-content" class="dm-stage" role="main">
                @include('frontend.chat.partials.chat-window', [
                    'selectedConversationId' => $selectedConversation['id'] ?? null,
                    'selectedConversation' => $selectedConversation,
                    'messages' => $selectedConversation ? $messageItems : [],
                    'emptyState' => $emptyState,
                ])
            </main>
        </div>
    </div>

    <script id="conversation-bootstrap" type="application/json">@json($bootstrap)</script>

    @push('scripts')
        @vite(['resources/js/frontend/sidebar-connection.js'])
    @endpush
@endsection
