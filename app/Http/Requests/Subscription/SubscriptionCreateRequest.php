<?php

namespace App\Http\Requests\Subscription;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SubscriptionCreateRequest
 *
 * Form request class for creating an Subscription.
 *
 * @package App\Http\Requests
 */
class SubscriptionCreateRequest extends FormRequest
{
    /**
     * @var  string
     */
    private $textValidationRule = 'required|string|min:1|max:255';

    /**
     * @var  string
     */
    private $dateValidationRule = 'required|date_format:Y-m-d';

    /**
     * @var  string
     */
    private $boolenValidationRule = 'in:1,0';

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool True if the user is authorized, false otherwise.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string> The validation rules.
     */
    public function rules(): array
    {
        return [
            'name'        => $this->textValidationRule,
            'validity'    => $this->textValidationRule,
            'description' => $this->textValidationRule,
            'start_date'  => $this->dateValidationRule,
            'end_date'    => $this->dateValidationRule,
            'trial_plan'  => $this->boolenValidationRule,
            'status'      => $this->boolenValidationRule,
            'discount'    => 'required|numeric|min:0|max:50',
            'price'       => 'required|numeric',
        ];
    }
}
