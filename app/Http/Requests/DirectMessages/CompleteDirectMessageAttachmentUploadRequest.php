<?php
namespace App\Http\Requests\DirectMessages;

use App\DTO\DirectMessages\CompleteDirectMessageAttachmentUploadData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload used to finish a chunked direct-message image upload.
 */
class CompleteDirectMessageAttachmentUploadRequest extends FormRequest
{
    private const MIN_ONE = 'min:1';

    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $maxSizeBytes = (int) config('chat.max_file_size_mb', 5) * 1024 * 1024;

        return [
            'upload_id'           => ['required', 'string', 'max:255'],
            'key'                 => ['required', 'string', 'max:2048'],
            'file_name'           => ['required', 'string', 'max:255'],
            'content_type'        => ['required', 'string', 'starts_with:image/'],
            'file_size'           => ['required', 'integer', self::MIN_ONE, 'max:' . $maxSizeBytes],
            'parts'               => ['required', 'array', self::MIN_ONE],
            'parts.*.part_number' => ['required', 'integer', self::MIN_ONE],
            'parts.*.etag'        => ['required', 'string'],
        ];
    }

    /**
     * @return CompleteDirectMessageAttachmentUploadData
     */
    public function toDto(): CompleteDirectMessageAttachmentUploadData
    {
        return new CompleteDirectMessageAttachmentUploadData(
            uploadId: trim((string) $this->input('upload_id', '')),
            key: trim((string) $this->input('key', '')),
            parts: (array) $this->input('parts', []),
            fileName: trim((string) $this->input('file_name', '')),
            contentType: trim((string) $this->input('content_type', '')),
            fileSize: (int) $this->integer('file_size'),
        );
    }
}
