<?php

namespace App\Http\Requests\DirectMessages;

use App\DTO\DirectMessages\InitiateDirectMessageAttachmentUploadData;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload used to start a chunked direct-message image upload.
 */
class InitiateDirectMessageAttachmentUploadRequest extends FormRequest
{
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
            'file_name' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'string', 'starts_with:image/'],
            'file_size' => ['required', 'integer', 'min:1', 'max:' . $maxSizeBytes],
        ];
    }

    /**
     * @return InitiateDirectMessageAttachmentUploadData
     */
    public function toDto(): InitiateDirectMessageAttachmentUploadData
    {
        return new InitiateDirectMessageAttachmentUploadData(
            fileName: trim((string) $this->input('file_name', '')),
            contentType: trim((string) $this->input('content_type', '')),
            fileSize: (int) $this->integer('file_size'),
        );
    }
}
