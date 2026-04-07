<?php declare(strict_types=1);

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ToggleVisibilityRequest
 *
 * Validates requests for toggling profile field visibility.
 */
final class ToggleVisibilityRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'field'     => 'required|string|not_in:profile_name',
            'is_visible' => 'required|boolean',
        ];
    }
}
