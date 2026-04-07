<?php declare(strict_types=1);

namespace App\Support\Workplace;

use App\Enums\WorkplaceStatusEnum;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * Shared validation rules for creating workplace employee users (form + CSV import).
 */
final class WorkplaceEmployeeUserCreationValidation
{
    private const EMAIL_MIN = 'min:1';

    private const EMAIL_MAX = 'max:255';

    /**
     * @return array<int, mixed>
     */
    public static function emailRulesForCreateForm(): array
    {
        return [
            'required',
            'email',
            self::EMAIL_MIN,
            self::EMAIL_MAX,
            Rule::unique(User::class, 'email')->whereNull('deleted_at'),
        ];
    }

    /**
     * Email rules for CSV rows (uniqueness checked separately against DB + file).
     *
     * @return array<int, mixed>
     */
    public static function emailRulesForCsvRow(): array
    {
        return ['required', 'email', self::EMAIL_MIN, self::EMAIL_MAX];
    }

    /**
     * @return array<int, mixed>
     */
    public static function workplaceIdRules(): array
    {
        return self::activeWorkplaceIdRules();
    }

    /**
     * Active, non-deleted workplace (for employee assignment / reassignment).
     *
     * @return array<int, mixed>
     */
    public static function activeWorkplaceIdRules(): array
    {
        return [
            'required',
            'integer',
            Rule::exists('workplaces', 'id')
                ->whereNull('deleted_at')
                ->where('status', WorkplaceStatusEnum::ACTIVE->value),
        ];
    }
}

