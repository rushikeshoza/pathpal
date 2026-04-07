<?php declare(strict_types=1);

namespace App\Exports;

use App\Enums\UserTypeEnum;
use App\Services\FrontUserService;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
    /**
     * @var array<string, mixed>
     */
    protected array $filters;

    protected FrontUserService $frontUserService;

    /**
     * @param array<string, mixed> $filters
     * @param FrontUserService     $frontUserService
     */
    public function __construct(array $filters, FrontUserService $frontUserService)
    {
        $this->filters = $filters;
        $this->frontUserService = $frontUserService;
    }

    public function query(): Builder
    {
        $filters = $this->filters;

        $filters['user_type'] = $filters['user_type'] ?? UserTypeEnum::INDIVIDUAL->value;

        return $this->frontUserService
            ->getFilteredFrontUsersQuery($filters)
            ->select('users.*');
    }

    public function headings(): array
    {
        return [
            trans('common.uuid'),
            trans('user.name'),
            trans('user.email'),
            trans('user.location'),
            trans('user.date_of_birth'),
            trans('user.subscription_status'),
            trans('user.registered_at'),
            trans('common.status'),
        ];
    }

    public function map($user): array
    {
        $location = collect([
            $user->profile?->address,
            $user->profile?->city?->name,
            $user->profile?->state?->name,
            $user->profile?->country?->name
        ])->filter()->implode(', ');

        return [
            $user->uuid,
            trim($user->first_name . ' ' . $user->last_name),
            $user->email,
            $location ?: '-',
            $user->profile?->date_of_birth ?? '-',
            $user->subscription?->status ?? '-',
            $user->created_at?->format('Y-m-d') ?? '-',
            $user->status,
        ];
    }
}
