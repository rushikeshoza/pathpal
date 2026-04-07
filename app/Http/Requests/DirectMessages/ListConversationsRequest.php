<?php declare(strict_types=1);

namespace App\Http\Requests\DirectMessages;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the page parameter for conversation listing.
 */
class ListConversationsRequest extends FormRequest
{
    /**
     * Ensure only authenticated users can fetch direct-message conversations.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the page parameter for conversation listing.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'page'   => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Get the validated page number.
     *
     * @return int
     */
    public function getPage(): int
    {
        return (int) $this->input('page', 1);
    }

    /**
     * Get the validated search query.
     *
     * @return string|null
     */
    public function getSearch(): ?string
    {
        return $this->input('search');
    }
}
