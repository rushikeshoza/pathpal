<?php declare(strict_types=1);

// app/Http/Requests/SubscriptionPlan/UpdateSubscriptionPlanPricingRequest.php

namespace App\Http\Requests\SubscriptionPlan;

use App\Enums\SubscriptionPlanDiscountTypeEnum;
use App\Support\Subscription\SubscriptionPlanPricingMath;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates admin subscription plan base price + discount (benefits not editable).
 */
class UpdateSubscriptionPlanPricingRequest extends FormRequest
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
    public function rules(): array
    {
        $min = (float) config('subscription_plans.price_min');
        $max = (float) config('subscription_plans.price_max');
        $pctMin = (int) config('subscription_plans.percent_discount_min');
        $pctMax = (int) config('subscription_plans.percent_discount_max');
        $type = (string) $this->input('discount_type');

        $discountRules = match ($type) {
            SubscriptionPlanDiscountTypeEnum::PERCENT->value => [
                'required',
                'numeric',
                'min:' . $pctMin,
                'max:' . $pctMax,
            ],
            SubscriptionPlanDiscountTypeEnum::FIXED->value => [
                'required',
                'numeric',
                'between:' . $min . ',' . $max,
            ],
            default => ['nullable'],
        };

        return [
            'price' => ['required', 'numeric', 'between:' . $min . ',' . $max],
            'discount_type' => [
                'required',
                'string',
                Rule::in(array_column(SubscriptionPlanDiscountTypeEnum::cases(), 'value')),
            ],
            'discount_value' => $discountRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $pctMin = (int) config('subscription_plans.percent_discount_min');
        $pctMax = (int) config('subscription_plans.percent_discount_max');
        $min = config('subscription_plans.price_min');
        $max = config('subscription_plans.price_max');

        return [
            'price.required' => trans('subscription_plans.validation.price_required'),
            'price.numeric' => trans('subscription_plans.validation.price_numeric'),
            'price.between' => trans('subscription_plans.validation.price_between', [
                'min' => $min,
                'max' => $max,
            ]),
            'discount_value.required' => trans('subscription_plans.validation.discount_value_required'),
            'discount_value.numeric' => trans('subscription_plans.validation.discount_value_numeric'),
            'discount_value.between' => trans('subscription_plans.validation.discount_fixed_between', [
                'min' => $min,
                'max' => $max,
            ]),
            'discount_value.min' => trans('subscription_plans.validation.discount_percent_min', [
                'min' => $pctMin,
            ]),
            'discount_value.max' => trans('subscription_plans.validation.discount_percent_max', [
                'max' => $pctMax,
            ]),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'price' => trans('subscription_plans.fields.price'),
            'discount_value' => trans('subscription_plans.fields.discount_value'),
            'discount_type' => trans('subscription_plans.fields.discount_type'),
        ];
    }

    /**
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->applyPricingBusinessRules($v);
        });
    }

    /**
     * @return array<string, float|string|null>
     */
    public function validatedPricingPayload(): array
    {
        /** @var array<string, float|string|null> */
        return $this->validated();
    }

    /**
     * @param Validator $v Laravel validator instance.
     * @return void
     */
    private function applyPricingBusinessRules(Validator $v): void
    {
        if ($v->errors()->isNotEmpty()) {
            return;
        }

        $this->assertUsdWholeDigitsWithinLimit($v, 'price', $this->input('price'));

        $typeRaw = (string) $this->input('discount_type');
        if ($typeRaw === SubscriptionPlanDiscountTypeEnum::PERCENT->value) {
            $this->assertPercentDiscountIsWholeNumber($v, $this->input('discount_value'));
        }
        if ($typeRaw === SubscriptionPlanDiscountTypeEnum::FIXED->value) {
            $this->assertUsdWholeDigitsWithinLimit($v, 'discount_value', $this->input('discount_value'));
        }

        $type = SubscriptionPlanDiscountTypeEnum::from($typeRaw);
        $original = (float) $this->input('price');
        $dv = $this->input('discount_value');

        if ($type === SubscriptionPlanDiscountTypeEnum::FIXED) {
            $fixed = (float) $dv;
            if ($fixed >= $original) {
                $v->errors()->add(
                    'discount_value',
                    trans('subscription_plans.errors.fixed_discount_too_large'),
                );
            }
        }

        $parsedDiscount = $this->parsedDiscountValueForMath($type, $dv);
        $final = SubscriptionPlanPricingMath::finalPriceUsd($original, $type, $parsedDiscount);

        $floor = (float) config('subscription_plans.minimum_final_price_usd');
        if ($final < $floor) {
            $v->errors()->add(
                'discount_value',
                trans('subscription_plans.errors.final_below_minimum'),
            );
        }
    }

    /**
     * @param Validator $v     Validator receiving errors.
     * @param string    $attr  Field name (price or discount_value).
     * @param mixed     $raw   Submitted scalar.
     * @return void
     */
    /**
     * @param Validator $v   Validator receiving errors.
     * @param mixed     $raw Submitted discount value.
     * @return void
     */
    private function assertPercentDiscountIsWholeNumber(Validator $v, mixed $raw): void
    {
        if ($raw === null || $raw === '' || ! is_numeric($raw)) {
            return;
        }

        $value = (float) $raw;
        if (abs($value - round($value)) <= 0.00001) {
            return;
        }

        $v->errors()->add(
            'discount_value',
            trans('subscription_plans.validation.discount_percent_whole'),
        );
    }

    /**
     * @param Validator $v     Validator receiving errors.
     * @param string    $attr  Field name (price or discount_value).
     * @param mixed     $raw   Submitted scalar.
     * @return void
     */
    private function assertUsdWholeDigitsWithinLimit(Validator $v, string $attr, mixed $raw): void
    {
        if ($raw === null || $raw === '' || ! is_numeric($raw)) {
            return;
        }

        $maxDigits = (int) config('subscription_plans.usd_money_max_whole_number_digits', 5);
        if (! $this->usdWholeNumberDigitsExceed((float) $raw, $maxDigits)) {
            return;
        }

        $label = $attr === 'price'
            ? trans('subscription_plans.fields.price')
            : trans('subscription_plans.fields.discount_value');

        $v->errors()->add(
            $attr,
            trans('subscription_plans.validation.usd_whole_digits', [
                'attribute' => $label,
                'max' => $maxDigits,
            ]),
        );
    }

    /**
     * @param float $value    Positive USD amount.
     * @param int   $maxDigits Allowed digits in the whole-number part (before cents).
     */
    private function usdWholeNumberDigitsExceed(float $value, int $maxDigits): bool
    {
        if ($value <= 0.0) {
            return false;
        }

        $whole = (int) floor($value);
        if ($whole === 0) {
            return false;
        }

        return strlen((string) $whole) > $maxDigits;
    }

    /**
     * @param mixed $discountRaw Raw discount input.
     */
    private function parsedDiscountValueForMath(SubscriptionPlanDiscountTypeEnum $type, mixed $discountRaw): ?float
    {
        if ($type === SubscriptionPlanDiscountTypeEnum::NONE) {
            return null;
        }

        if ($discountRaw === null || $discountRaw === '') {
            return null;
        }

        return (float) $discountRaw;
    }
}
