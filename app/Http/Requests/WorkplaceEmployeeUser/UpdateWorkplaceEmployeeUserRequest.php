<?php declare(strict_types=1);

namespace App\Http\Requests\WorkplaceEmployeeUser;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkplaceEmployeeUserRequest extends FormRequest
{
    private const EMAIL_MIN = 'min:1';
    private const EMAIL_MAX = 'max:255';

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
            'email' => [
                'required',
                'email',
                self::EMAIL_MIN,
                self::EMAIL_MAX,
            ],
        ];
    }
}
