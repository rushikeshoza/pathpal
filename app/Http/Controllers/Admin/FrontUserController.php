<?php declare(strict_types=1);

// app/Http/Controllers/Admin/FrontUserController.php

namespace App\Http\Controllers\Admin;

use App\Contracts\IAdminCsvExportService;
use App\Contracts\IAdminFrontUserKycUpdateService;
use App\DataTables\FrontUserDataTable;
use App\Enums\SubscriptionStatusEnum;
use App\Enums\UserTypeEnum;
use App\Exports\UsersExport;
use App\Http\Requests\User\KycInfoUpdateRequest;
use App\Services\CountryService;
use App\Services\FrontUserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Throwable;

/**
 * Admin listing and profile management for registered (front) users.
 */
class FrontUserController extends AdminBaseController
{
    /**
     * @param FrontUserDataTable              $frontUsersDataTable
     * @param FrontUserService                $frontUserService
     * @param CountryService                  $countryService
     * @param IAdminCsvExportService          $adminCsvExportService
     * @param IAdminFrontUserKycUpdateService $kycUpdateService
     */
    public function __construct(
        protected FrontUserDataTable $frontUsersDataTable,
        protected FrontUserService $frontUserService,
        protected CountryService $countryService,
        protected IAdminCsvExportService $adminCsvExportService,
        protected IAdminFrontUserKycUpdateService $kycUpdateService,
    ) {
        $this->moduleName = trans('admin-user.module_name');
    }

    /**
     * @return View|RedirectResponse
     */
    public function index(): mixed
    {
        try {
            $userTypes = UserTypeEnum::cases();
            $subscriptionStatuses = SubscriptionStatusEnum::cases();
            $countries = $this->countryService
                ->getCountriesQuery()
                ->where('status', '1')
                ->orderBy('name')
                ->get();

            return $this->frontUsersDataTable->render(
                $this->adminViewPrefix . 'front-user.index',
                compact('userTypes', 'subscriptionStatuses', 'countries'),
            );
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'dashboard');
        }
    }

    /**
     * @return View|RedirectResponse
     */
    public function edit(string $userUuid): mixed
    {
        try {
            $user = $this->frontUserService->findByUserUuid($userUuid);
            $user->load('profile.country', 'profile.state', 'profile.city');
            $countries = $this->countryService->getAll();
            $userProfile = $user->profile;
            $selectedCountryUuid = optional($userProfile->country)->uuid;
            $selectedStateUuid = optional($userProfile->state)->uuid;
            $selectedCityUuid = optional($userProfile->city)->uuid;
            $states = collect();
            $cities = collect();

            return view(
                $this->adminViewPrefix . 'front-user.edit',
                compact(
                    'userProfile',
                    'userUuid',
                    'countries',
                    'cities',
                    'states',
                    'selectedCityUuid',
                    'selectedCountryUuid',
                    'selectedStateUuid',
                ),
            );
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'front-users.index');
        }
    }

    /**
     * @return RedirectResponse
     */
    public function redirectUpdateGet(string $userUuid): RedirectResponse
    {
        return Redirect::route($this->adminRoutePrefix . 'front-users.edit', ['userUuid' => $userUuid]);
    }

    /**
     * @return RedirectResponse
     */
    public function update(string $userUuid, KycInfoUpdateRequest $request): RedirectResponse
    {
        return $this->kycUpdateService->updateKycProfile(
            $userUuid,
            $request->validated(),
            fn (Throwable $th): RedirectResponse => $this->handleControllerError(
                $th,
                $this->adminRoutePrefix . 'front-users.index',
            ),
            $this->adminRoutePrefix . 'front-users.edit',
        );
    }

    /**
     * @return View|RedirectResponse
     */
    public function view(string $adminUserUuid): mixed
    {
        try {
            $user = $this->frontUserService->findByUserUuid($adminUserUuid);
            if ($user) {
                $user->loadMissing(['profile.country', 'profile.state', 'profile.city']);
            }

            return view($this->adminViewPrefix . 'front-user.view', ['user' => $user]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . 'admin-users.index');
        }
    }

    /**
     * @return mixed
     */
    public function export(Request $request): mixed
    {
        return $this->adminCsvExportService->downloadCsv(
            new UsersExport($request->all(), $this->frontUserService),
            'users',
        );
    }
}
