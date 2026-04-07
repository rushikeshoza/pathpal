<?php

declare(strict_types=1);

// app/Http/Requests/User/UserCreateRequest.php

namespace App\Http\Requests\User;

use App\Contracts\WorkplaceEmployeeRepository;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Class UserCreateRequest
 *
 * Form request class for creating an user.
 *
 * @package App\Http\Requests
 */
class UserCreateRequest extends FormRequest
{
    /**
     * @var string
     */
    private const REQUIRED_RULE = 'required';

    /**
     * @var string
     */
    private const STRING_RULE = 'string';

    /**
     * @var string
     */
    private const MIN_LENGTH_1 = 'min:1';

    /**
     * @var string
     */
    private const MAX_LENGTH_255 = 'max:255';

    /**
     * @var string
     */
    private const NO_HTML_TAGS = 'regex:/^[^<>]*$/';

    /**
     * @var WorkplaceEmployeeRepository
     */
    protected WorkplaceEmployeeRepository $workplaceEmployeeRepository;

    /**
     * UserCreateRequest constructor.
     *
     * @param  WorkplaceEmployeeRepository  $workplaceEmployeeRepository
     */
    public function __construct(WorkplaceEmployeeRepository $workplaceEmployeeRepository)
    {
        $this->workplaceEmployeeRepository = $workplaceEmployeeRepository;
        parent::__construct();
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'first_name' => [
                self::REQUIRED_RULE,
                self::STRING_RULE,
                self::MIN_LENGTH_1,
                self::MAX_LENGTH_255,
                self::NO_HTML_TAGS,
            ],
            'last_name' => [
                self::REQUIRED_RULE,
                self::STRING_RULE,
                self::MIN_LENGTH_1,
                self::MAX_LENGTH_255,
                self::NO_HTML_TAGS,
            ],
            'email' => [
                self::REQUIRED_RULE,
                'email',
                self::MIN_LENGTH_1,
                self::MAX_LENGTH_255,
                Rule::unique(User::class, 'email')->whereNull('deleted_at'),
            ],
            'password' => [
                self::REQUIRED_RULE,
                self::STRING_RULE,
                Password::min(8)->mixedCase()->numbers()->symbols()->max(15),
            ],
            'confirm_password' => [
                self::REQUIRED_RULE,
                'same:password',
            ],
        ];

        return $this->appendWorkplaceRules($rules);
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    private function appendWorkplaceRules(array $rules): array
    {
        if ($this->route('userType') === UserTypeEnum::WORKPLACE->value) {
            $rules['workplace_id'] = [self::REQUIRED_RULE, 'exists:workplaces,id'];
            $rules['email'][] = function ($attribute, $value, $fail): void {
                $workplaceId = $this->input('workplace_id');
                if ($workplaceId) {
                    $valid = $this->workplaceEmployeeRepository->isEmployeeEmailValid((int) $workplaceId, $value);
                    if (!$valid) {
                        $fail(trans('user.email_id_not_associated_with_selected_workplace', [$attribute => $value]));
                    }
                }
            };
            $rules['is_anonymous'] = ['boolean'];
        }

        return $rules;
    }
}
