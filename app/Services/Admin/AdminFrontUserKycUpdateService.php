<?php declare(strict_types=1);

// app/Services/Admin/AdminFrontUserKycUpdateService.php

namespace App\Services\Admin;

use App\Contracts\IAdminFrontUserKycUpdateService;
use App\DTO\Frontend\KycInfoDTO;
use App\Models\User;
use App\Services\CityService;
use App\Services\CountryService;
use App\Services\FrontUserService;
use App\Services\StateService;
use App\Services\UserProfileService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Throwable;

class AdminFrontUserKycUpdateService implements IAdminFrontUserKycUpdateService
{
    /**
     * @param FrontUserService      $frontUserService
     * @param CountryService        $countryService
     * @param StateService          $stateService
     * @param CityService           $cityService
     * @param UserProfileService    $userProfileService
     */
    public function __construct(
        private readonly FrontUserService $frontUserService,
        private readonly CountryService $countryService,
        private readonly StateService $stateService,
        private readonly CityService $cityService,
        private readonly UserProfileService $userProfileService,
    ) {
    }

    /**
     * @param array<string, mixed> $validated
     * @param callable(Throwable): RedirectResponse $handleThrowable
     */
    public function updateKycProfile(
        string $userUuid,
        array $validated,
        callable $handleThrowable,
        string $successRouteName,
    ): RedirectResponse {
        DB::beginTransaction();
        try {
            $redirect = $this->resolveKycUpdateRedirect($userUuid, $validated);
            if ($redirect !== null) {
                DB::rollBack();

                return $redirect;
            }
            DB::commit();

            return $this->successRedirect($userUuid, $validated, $successRouteName);
        } catch (Throwable $th) {
            DB::rollBack();

            return $handleThrowable($th);
        }
    }

    /**
     * @param array<string, mixed> $validated
     */
    private function resolveKycUpdateRedirect(string $userUuid, array $validated): ?RedirectResponse
    {
        $user = $this->frontUserService->findByUserUuid($userUuid);
        if (! $user instanceof User) {
            return Redirect::back()->with('error', trans('common.record_not_found'));
        }

        $country = $this->countryService->findByCountryUuid($validated['country_id']);
        $state = $this->stateService->findByStateUuid($validated['state_id']);
        $city = $this->cityService->findByCityUuid($validated['city_id']);

        if ($country === null || $state === null || $city === null) {
            return Redirect::back()->with('error', trans('common.record_not_found'));
        }

        $dateOfBirth = Carbon::parse((string) $validated['date_of_birth'])->format('d/m/Y');
        $dto = new KycInfoDTO(
            countryId: (int) $country->id,
            address: (string) $validated['address'],
            cityId: (int) $city->id,
            stateId: (int) $state->id,
            postalCode: (string) $validated['postal_code'],
            mobileCountryCode: (string) $validated['mobile_country_code'],
            mobileNumber: (string) $validated['mobile_number'],
            dateOfBirth: $dateOfBirth,
        );
        $this->userProfileService->saveKycInfo($user, $dto);

        return null;
    }

    /**
     * @param array<string, mixed> $validated
     */
    private function successRedirect(
        string $userUuid,
        array $validated,
        string $successRouteName,
    ): RedirectResponse {
        $msg = trans('common.update_successfully', ['module' => trans('user.module_name')]);
        app('logging')->logInfo(msg: $msg, uuid: $userUuid, data: $validated);

        return Redirect::route($successRouteName, ['userUuid' => $userUuid])->with('success', $msg);
    }
}
