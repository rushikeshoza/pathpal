<?php declare(strict_types=1);

// app/Http/Requests/Admin/TransactionListRequest.php
namespace App\Http\Requests\Admin;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TransactionListRequest extends FormRequest
{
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id',
            'plan_type' => 'nullable|string|exists:subscription_plans,slug',
            'status' => ['nullable', new Enum(PaymentStatusEnum::class)],
            'transaction_type' => ['nullable', new Enum(PaymentTypeEnum::class)],
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ];
    }
}
