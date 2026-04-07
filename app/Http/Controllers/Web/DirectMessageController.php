<?php
namespace App\Http\Controllers\Web;

use App\Http\Requests\DirectMessages\CompleteDirectMessageAttachmentUploadRequest;
use App\Http\Requests\DirectMessages\HistoryDirectMessagesRequest;
use App\Http\Requests\DirectMessages\InitiateDirectMessageAttachmentUploadRequest;
use App\Http\Requests\DirectMessages\LatestDirectMessagesRequest;
use App\Http\Requests\DirectMessages\ListConversationsRequest;
use App\Http\Requests\DirectMessages\MarkDirectMessageSeenRequest;
use App\Http\Requests\DirectMessages\StoreDirectMessageRequest;
use App\Http\Requests\DirectMessages\UpdateDirectMessageStatusRequest;
use App\Models\User;
use App\Services\DirectMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DirectMessageController extends FrontendBaseController
{
    public function __construct(
        private readonly DirectMessageService $directMessageService,
    ) {
    }

    /**
     * Render the community conversations page with an optional selected chat.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $conversationUuid = trim((string) $request->query('conversation', ''));

        if ($conversationUuid !== '') {
            $user     = User::query()->where('uuid', $conversationUuid)->firstOrFail();
            $pageData = $this->directMessageService->buildPageData($request->user(), $user);

            return view('frontend.chat.dm', $pageData->toViewData());
        }

        return view('frontend.chat.dm', $this->directMessageService->buildInboxViewData($request->user()));
    }

    /**
     * Render the direct-message screen for the selected user.
     *
     * @param Request $request
     * @param User $user
     * @return View
     */
    public function show(Request $request, User $user): View
    {
        $pageData = $this->directMessageService->buildPageData($request->user(), $user);

        return view('frontend.chat.dm', $pageData->toViewData());
    }

    /**
     * Fetch a paginated list of the authenticated user's conversations.
     *
     * @param ListConversationsRequest $request
     * @return JsonResponse
     */
    public function conversations(ListConversationsRequest $request): JsonResponse
    {
        $data = $this->directMessageService->getPaginatedSidebar(
            $request->user(),
            $this->directMessageService->getSidebarPageSize(),
            $request->getPage(),
            $request->getSearch(),
        );

        return response()->json($data);
    }

    /**
     * Store a newly submitted direct message and return its payload.
     *
     * @param StoreDirectMessageRequest $request
     * @return JsonResponse
     */
    public function store(StoreDirectMessageRequest $request): JsonResponse
    {
        $message = $this->directMessageService->sendMessage(
            sender: $request->user(),
            data: $request->toDto(),
        );

        return response()->json($message->toArray());
    }

    /**
     * Start a chunked S3 upload for a direct-message image attachment.
     *
     * @param InitiateDirectMessageAttachmentUploadRequest $request
     * @return JsonResponse
     */
    public function initiateAttachmentUpload(
        InitiateDirectMessageAttachmentUploadRequest $request,
    ): JsonResponse {
        $payload = $this->directMessageService->initiateAttachmentUpload(
            $request->user(),
            $request->toDto(),
        );

        if ($payload === null) {
            return response()->json([
                'message' => 'Unable to start image upload.',
            ], 422);
        }

        return response()->json($payload);
    }

    /**
     * Complete a chunked S3 upload for a direct-message image attachment.
     *
     * @param CompleteDirectMessageAttachmentUploadRequest $request
     * @return JsonResponse
     */
    public function completeAttachmentUpload(
        CompleteDirectMessageAttachmentUploadRequest $request,
    ): JsonResponse {
        $payload = $this->directMessageService->completeAttachmentUpload(
            $request->user(),
            $request->toDto(),
        );

        if ($payload === null) {
            return response()->json([
                'message' => 'Unable to complete image upload.',
            ], 422);
        }

        return response()->json($payload);
    }

    /**
     * Fetch the latest direct messages after the provided cursor.
     *
     * @param LatestDirectMessagesRequest $request
     * @param User $user
     * @return JsonResponse
     */
    public function latest(LatestDirectMessagesRequest $request, User $user): JsonResponse
    {
        return response()->json([
            'messages'         => $this->directMessageService->getMessagesAfter(
                authenticatedUser: $request->user(),
                otherUser: $user,
                afterId: (int) $request->integer('after_id', 0),
            ),
            'seen_message_ids' => $this->directMessageService->getSeenMessageIdsAfter(
                authenticatedUser: $request->user(),
                otherUser: $user,
                afterId: (int) $request->integer('seen_after_id', 0),
            ),
        ]);
    }

    /**
     * Fetch older direct messages before the provided cursor.
     *
     * @param HistoryDirectMessagesRequest $request
     * @param User $user
     * @return JsonResponse
     */
    public function history(HistoryDirectMessagesRequest $request, User $user): JsonResponse
    {
        $history = $this->directMessageService->getMessagesBefore(
            authenticatedUser: $request->user(),
            otherUser: $user,
            beforeId: (int) $request->integer('before_id'),
        );

        return response()->json([
            'messages' => $history['messages'],
            'has_more' => $history['hasMore'],
        ]);
    }

    /**
     * Mark unread direct messages as seen for the active conversation.
     *
     * @param MarkDirectMessageSeenRequest $request
     * @return JsonResponse
     */
    public function markSeen(MarkDirectMessageSeenRequest $request): JsonResponse
    {
        $messageIds = $this->directMessageService->markSeen(
            $request->user(),
            (int) $request->integer('sender_id'),
        );

        return response()->json([
            'status'      => 'ok',
            'message_ids' => $messageIds,
        ]);
    }

    /**
     * Broadcast delivered or seen status updates for the active DM conversation.
     *
     * @param UpdateDirectMessageStatusRequest $request
     * @return JsonResponse
     */
    public function updateStatus(UpdateDirectMessageStatusRequest $request): JsonResponse
    {
        $senderId = (int) $request->integer('sender_id');
        $status   = (string) $request->string('status');

        $messageIds = $status === 'delivered'
            ? $this->directMessageService->markDelivered(
            $request->user(),
            $senderId,
            $request->input('message_ids', []),
        )
            : $this->directMessageService->markSeen($request->user(), $senderId);

        return response()->json([
            'status'      => 'ok',
            'message_ids' => $messageIds,
        ]);
    }

    /**
     * Return unread direct-message counts grouped by sender.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json($this->directMessageService->getUnreadCounts($request->user()));
    }
}
