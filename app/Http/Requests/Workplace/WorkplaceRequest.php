<?php declare(strict_types=1);

namespace App\Http\Requests\Workplace;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkplaceRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return [
            'workplaceUuid' => $this->route('workplaceUuid'),
        ] + $this->all();
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[A-Za-z0-9])[A-Za-z0-9 ]+$/',
                $this->uniqueNameRule(),
            ],
            'address' => ['nullable', 'string', 'max:2000'],
        ];

        if (!$this->isStoreRequest()) {
            $rules['workplaceUuid'] = [
                'required',
                'string',
                Rule::exists('workplaces', 'uuid')->whereNull('deleted_at'),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Workplace name is required.',
            'name.regex' => 'Workplace name must contain only alphanumeric characters (letters and numbers).',
            'name.unique' => trans('workplace.messages.workplace_already_exists'),
        ];
    }

    /**
     * @return bool
     */
    private function isStoreRequest(): bool
    {
        return $this->isMethod('post');
    }

    /**
     * @return string|null
     */
    private function workplaceUuidForUniqueCheck(): ?string
    {
        if ($this->isStoreRequest()) {
            return null;
        }

        $workplaceUuid = (string) $this->route('workplaceUuid', '');

        return trim($workplaceUuid) !== '' ? $workplaceUuid : null;
    }

    /**
     * @return Closure
     */
    private function uniqueNameRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            unset($attribute);

            $normalizedName = mb_strtolower(trim((string) $value));
            $workplaceUuid = $this->workplaceUuidForUniqueCheck();

            $query = DB::table('workplaces')
                ->whereNull('deleted_at')
                ->whereRaw('LOWER(name) = ?', [$normalizedName]);

            if ($workplaceUuid !== null) {
                $query->where('uuid', '!=', $workplaceUuid);
            }

            if ($query->exists()) {
                $fail(trans('workplace.messages.workplace_already_exists'));
            }
        };
    }
}
