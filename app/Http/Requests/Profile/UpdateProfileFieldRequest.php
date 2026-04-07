<?php declare(strict_types=1);

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateProfileFieldRequest
 *
 * Validates requests for updating a single profile field.
 */
final class UpdateProfileFieldRequest extends FormRequest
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
            'field' => 'required|string|in:gender,sexuality,profile_name,grief,date_of_birth,location,ethnicity,' .
                'hair_color,eye_color,children,pets,religion,occupation,education_level,spoken_languages,' .
                'relationship_type,gender_preference',
            'value'      => 'nullable',
            'first_name' => 'nullable|string|max:50',
            'last_name'  => 'nullable|string|max:50',
            'is_visible' => 'nullable|boolean',
        ];
    }
}
