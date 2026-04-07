<?php
namespace App\Http\Requests\DirectMessages;

use App\DTO\DirectMessages\SendPrivateMessageData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload used to send a direct message from the frontend.
 */
class StoreDirectMessageRequest extends FormRequest
{
    /**
     * Validation rule used for attachment child fields.
     * @var string
     */
    private const REQUIRED_WITH_ATTACHMENTS = 'required_with:attachments';

    /**
     * Ensure only authenticated users can send direct messages.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate message text, receiver, and uploaded attachment metadata.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $maxFiles       = (int) config('chat.max_file_uploads', 1);
        $maxSizeBytes   = (int) config('chat.max_file_size_mb', 5) * 1024 * 1024;
        $attachmentDisk = (string) config('chat.attachment_disk', 's3');

        return [
            'body'                   => ['nullable', 'string', 'max:1000'],
            'receiver_id'            => ['required', 'integer', 'exists:users,id'],
            'attachments'            => ['nullable', 'array', 'max:' . $maxFiles],
            'attachments.*.disk'     => [self::REQUIRED_WITH_ATTACHMENTS, 'string', 'in:' . $attachmentDisk],
            'attachments.*.path'     => [self::REQUIRED_WITH_ATTACHMENTS, 'string', 'max:2048'],
            'attachments.*.name'     => [self::REQUIRED_WITH_ATTACHMENTS, 'string', 'max:255'],
            'attachments.*.size'     => [
                self::REQUIRED_WITH_ATTACHMENTS,
                'integer',
                'min:1',
                'max:' . $maxSizeBytes,
            ],
            'attachments.*.mime'     => [self::REQUIRED_WITH_ATTACHMENTS, 'string', 'starts_with:image/'],
            'attachments.*.is_image' => [self::REQUIRED_WITH_ATTACHMENTS, 'boolean'],
        ];
    }

    /**
     * Convert validated request data into the service-layer DTO.
     *
     * @return SendPrivateMessageData
     */
    public function toDto(): SendPrivateMessageData
    {
        $attachments = collect((array) $this->input('attachments', []))
            ->map(function (array $attachment): array {
                return [
                    'disk'     => (string) ($attachment['disk'] ?? ''),
                    'path'     => (string) ($attachment['path'] ?? ''),
                    'name'     => (string) ($attachment['name'] ?? ''),
                    'size'     => (int) ($attachment['size'] ?? 0),
                    'mime'     => (string) ($attachment['mime'] ?? ''),
                    'is_image' => (bool) ($attachment['is_image'] ?? false),
                ];
            })
            ->values()
            ->all();

        return new SendPrivateMessageData(
            receiverId: (int) $this->integer('receiver_id'),
            body: trim((string) ($this->input('body') ?? '')),
            attachments: $attachments,
        );
    }
}
