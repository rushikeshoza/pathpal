<?php declare(strict_types=1);

namespace App\Http\Requests\Workshop;

use App\Enums\WorkshopCategoryStatusEnum;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkshopCategoryStoreRequest extends FormRequest
{
    private const MAX_NAME_LENGTH = 150;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:' . self::MAX_NAME_LENGTH,
                'regex:/^(?=.*[A-Za-z0-9])[A-Za-z0-9 ]+$/',
                $this->uniqueNameRule(),
            ],
            'status' => [
                'required',
                Rule::in(
                    array_map(
                        static fn (WorkshopCategoryStatusEnum $status) => $status->value,
                        WorkshopCategoryStatusEnum::cases()
                    )
                ),
            ],
        ];
    }

    /**
     * Custom validation messages for category creation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => trans('workshop.category.validation.name_required'),
            'name.regex' => 'Category name must contain only letters, numbers, and spaces.',
            'name.unique' => trans('workshop.category.validation.name_unique'),
            'status.required' => trans('workshop.category.validation.status_required'),
            'status.in' => trans('workshop.category.validation.status_invalid'),
        ];
    }

    /**
     * @return Closure
     */
    private function uniqueNameRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            unset($attribute);

            $name = mb_strtolower(trim((string) $value));

            $exists = DB::table('workshop_categories')
                ->whereNull('deleted_at')
                ->whereRaw('LOWER(name) = ?', [$name])
                ->exists();

            if ($exists) {
                $fail(trans('workshop.category.validation.name_unique'));
            }
        };
    }
}

