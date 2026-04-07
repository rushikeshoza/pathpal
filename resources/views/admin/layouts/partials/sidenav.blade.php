@php
    $mainSegment = request()->segment(2);
    $routeName = request()->route()->getName();
    $isCoachManagementOpen = $mainSegment === 'coaches' || $mainSegment === 'specialities';
    $isAffirmationManagementOpen = str_starts_with($routeName, 'admin.affirmations.')
        || str_starts_with($routeName, 'admin.affirmation-slots.');
    $isWorkshopManagementOpen = str_starts_with($routeName, 'admin.workshops.');
    $isWorkplaceManagementOpen =
        $mainSegment === 'workplaces'
        || $mainSegment === 'employees'
        || $mainSegment === 'workplace'
        || str_starts_with((string) $routeName, 'admin.workplaces.')
        || str_starts_with((string) $routeName, 'admin.workplace-employee-users.')
        || $routeName === 'admin.employees.index';
    $isUserManagementOpen = $mainSegment === 'users'
        || str_starts_with($routeName, 'admin.front-users.')
        || str_starts_with($routeName, 'admin.reported-users.')
        || str_starts_with($routeName, 'admin.blocked-users.');
    $isSubscriptionPaymentManagementOpen = $mainSegment === 'subscription-plans'
        || str_starts_with((string) $routeName, 'admin.subscription-plans.');
@endphp
<nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
    <div class="sidebar-inner px-4 pt-3">
        <div
            class="user-card d-flex d-md-none align-items-center justify-content-between
            justify-content-md-center pb-4">
            <div class="d-flex align-items-center">
                <div class="d-block">
                    <h2 class="h5 mb-3">Hi, {{ $logedInUser->name }}</h2>
                    <a href="@@path/pages/examples/sign-in.html"
                        class="btn btn-secondary btn-sm d-inline-flex align-items-center">
                        <i style="font-size: 20px;" class="bi bi-escape"></i>
                        Sign Out
                    </a>
                </div>
            </div>

            <div class="collapse-close d-md-none">
                <a href="#sidebarMenu" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="true" aria-label="Toggle navigation">
                    <i style="font-size: 20px;" class="bi bi-x-lg"></i>
                </a>
            </div>
        </div>

        <ul class="nav flex-column pt-3 pt-md-0">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center">
                    <span class="sidebar-icon">
                        <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Logo">
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <i style="font-size: 20px;" class="bi bi-pie-chart-fill"></i>
                    </span>
                    <span class="sidebar-text">{{ trans('dashboard.nav.dashboard') }}</span>
                </a>
            </li>
            @canany([$permissionSlugs['admin-users']['create'], $permissionSlugs['admin-users']['list']])
                <li class="nav-item">
                    <span data-bs-toggle="collapse" data-bs-target="#admin-user-sublist"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($mainSegment === 'admin-users') aria-expanded="true" @endif>
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-person-circle"></i>
                            </span>
                            <span class="sidebar-text">{{ trans('user.module_name_plural') }}</span>
                        </span>

                        <span class="link-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div class="multi-level collapse  @if ($mainSegment === 'admin-users') show @endif "
                        id="admin-user-sublist">
                        <ul class="flex-column nav">
                            @can($permissionSlugs['admin-users']['list'])
                                <li class="nav-item  @if ($routeName === 'admin.admin-users.index') active @endif ">
                                    <a class="nav-link d-flex justify-content-between" target="_self"
                                        href="{{ route('admin.admin-users.index') }}">
                                        <span class="sidebar-text">{{ trans('common.list') }}</span>
                                    </a>
                                </li>
                            @endcan

                            @can($permissionSlugs['admin-users']['create'])
                                <li class="nav-item @if ($routeName === 'admin.admin-users.create') active @endif">
                                    <a class="nav-link d-flex justify-content-between" target="_self"
                                        href="{{ route('admin.admin-users.create') }}">
                                        <span class="sidebar-text">{{ trans('common.create') }}</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            @canany([$permissionSlugs['roles']['create'], $permissionSlugs['roles']['list']])
                <li class="nav-item">
                    <span data-bs-toggle="collapse" data-bs-target="#role-sublist"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($mainSegment === 'roles') aria-expanded="true" @endif>
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-shield-lock-fill"></i>
                            </span>
                            <span class="sidebar-text">{{ trans('role.module_name_plural') }}</span>
                        </span>

                        <span class="link-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div class="multi-level collapse @if ($mainSegment === 'roles') show @endif"
                        id="role-sublist">
                        <ul class="flex-column nav">
                            @can($permissionSlugs['roles']['list'])
                                <li class="nav-item  @if ($routeName === 'admin.roles.index') active @endif ">
                                    <a target="_self" href="{{ route('admin.roles.index') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">{{ trans('common.list') }}</span>
                                    </a>
                                </li>
                            @endcan

                            @can($permissionSlugs['roles']['create'])
                                <li class="nav-item @if ($routeName === 'admin.roles.create') active @endif">
                                    <a target="_self" href="{{ route('admin.roles.create') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">{{ trans('common.create') }}</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            @canany([$permissionSlugs['subscriptions']['create'],
            $permissionSlugs['subscriptions']['list']])
                <li class="nav-item">
                    <span data-bs-toggle="collapse" data-bs-target="#subscription"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($mainSegment === 'subscription') aria-expanded="true" @endif>
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-person-fill"></i>
                            </span>
                            <span class="sidebar-text">{{ trans('subscription.module_name') }}</span>
                        </span>

                        <span class="link-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div class="multi-level collapse @if ($mainSegment === 'subscription')
                    show @endif"
                        id="subscription">
                        <ul class="flex-column nav">
                            @can($permissionSlugs['subscriptions']['list'])
                                <li class="nav-item  @if ($routeName === 'admin.subscriptions.index')
                                 active @endif ">
                                    <a target="_self" href="{{ route('admin.subscriptions.index') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">{{ trans('common.list') }}</span>
                                    </a>
                                </li>
                            @endcan

                            @can($permissionSlugs['subscriptions']['create'])
                                <li class="nav-item @if ($routeName === 'admin.subscriptions.create')
                                 active @endif">
                                    <a target="_self" href="{{ route('admin.subscriptions.create') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">{{ trans('common.create') }}</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            @canany([$permissionSlugs['subscription-plans']['list'], $permissionSlugs['subscriptions']['list']])
                <li class="nav-item">
                    <span data-bs-toggle="collapse" data-bs-target="#subscription-payment-sublist"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($isSubscriptionPaymentManagementOpen
                            || str_starts_with((string) $routeName, 'admin.transactions.'))
                            aria-expanded="true"
                        @endif>
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-credit-card-2-front"></i>
                            </span>
                            <span class="sidebar-text">Subscription & Payment Management</span>
                        </span>

                        <span class="link-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div class="multi-level collapse
                        @if ($isSubscriptionPaymentManagementOpen
                            || str_starts_with((string) $routeName, 'admin.transactions.')) show @endif"
                        id="subscription-payment-sublist">
                        <ul class="flex-column nav">
                            @can($permissionSlugs['subscription-plans']['list'])
                                <li class="nav-item
                                    @if ($routeName === 'admin.subscription-plans.index') active @endif ">
                                    <a target="_self" href="{{ route('admin.subscription-plans.index') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">Subscription Plans</span>
                                    </a>
                                </li>
                            @endcan

                            @can($permissionSlugs['subscriptions']['list'])
                                <li class="nav-item @if ($routeName === 'admin.transactions.index') active @endif">
                                    <a target="_self" href="{{ route('admin.transactions.index') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">Transactions List</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            @can($permissionSlugs['workshops']['list'])
                <li class="nav-item">
                    <span
                        data-bs-toggle="collapse"
                        data-bs-target="#workshop-management-sublist"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($isWorkshopManagementOpen) aria-expanded="true" @endif
                    >
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-calendar-week"></i>
                            </span>
                            <span class="sidebar-text">{{ trans('workshop.list_title') }}</span>
                        </span>
                        <span class="link-arrow">
                            <i style="font-size: 18px;" class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div
                        class="multi-level collapse @if ($isWorkshopManagementOpen) show @endif"
                        id="workshop-management-sublist"
                    >
                        <ul class="flex-column nav">
                            <li
                                class="nav-item
                                @if ($routeName === 'admin.workshops.index') active @endif"
                            >
                                <a
                                    class="nav-link d-flex justify-content-between"
                                    target="_self"
                                    href="{{ route('admin.workshops.index') }}"
                                >
                                    <span class="sidebar-text">{{ trans('workshop.module_name_plural') }}</span>
                                </a>
                            </li>
                            <li
                                class="nav-item
                                @if (str_starts_with($routeName, 'admin.workshops.categories.')) active @endif"
                            >
                                <a
                                    class="nav-link d-flex justify-content-between"
                                    target="_self"
                                    href="{{ route('admin.workshops.categories.index') }}"
                                >
                                    <span class="sidebar-text">
                                        {{ trans('workshop.category.module_name_plural') }}
                                    </span>
                                </a>
                            </li>
                            <li
                                class="nav-item
                                @if (
                                    $routeName === 'admin.workshops.bookings.index'
                                    || $routeName === 'admin.workshops.bookings'
                                ) active @endif"
                            >
                                <a
                                    class="nav-link d-flex justify-content-between"
                                    target="_self"
                                    href="{{ route('admin.workshops.bookings.index') }}"
                                >
                                    <span class="sidebar-text">
                                        {{ trans('workshop.labels.booking_management') }}
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan

            <li class="nav-item">
                <span
                    data-bs-toggle="collapse"
                    data-bs-target="#workplace-management-sublist"
                    class="nav-link d-flex justify-content-between align-items-center
                        @if ($isWorkplaceManagementOpen) active @endif"
                    @if ($isWorkplaceManagementOpen) aria-expanded="true" @endif
                >
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-building"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('common.workplace_management') }}</span>
                    </span>
                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div
                    id="workplace-management-sublist"
                    class="multi-level collapse @if ($isWorkplaceManagementOpen) show @endif"
                >
                    <ul class="flex-column nav">
                        <li class="nav-item @if (str_starts_with($routeName, 'admin.workplaces.')) active @endif">
                            <a
                                class="nav-link d-flex justify-content-between"
                                target="_self"
                                href="{{ route('admin.workplaces.index') }}"
                            >
                                <span class="sidebar-text">{{ trans('common.list') }}</span>
                            </a>
                        </li>

                        @can($permissionSlugs['users']['list'])
                            <li
                                class="nav-item
                                @if (
                                    str_starts_with($routeName, 'admin.workplace-employee-users.')
                                    || $routeName === 'admin.workplaces.employees'
                                ) active @endif"
                            >
                                <a
                                    class="nav-link d-flex justify-content-between"
                                    target="_self"
                                    href="{{ route('admin.workplace-employee-users.index') }}"
                                >
                                    <span class="sidebar-text">{{ trans('workplace.employee_management_title') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </div>
            </li>

            @can($permissionSlugs["enquiries"]["list"])
            <li class="nav-item">
                <a href="{{ route('admin.enquiry.index') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <i style="font-size: 20px;" class="bi bi-question-circle-fill"></i>
                    </span>
                    <span class="sidebar-text">{{ trans ('enquiry.module_name_plural') }}</span>
                </a>
            </li>
            @endcan

            @canany([
                $permissionSlugs["cms"]["list"],
                $permissionSlugs["cms"]["create"],
            ])
            <li class="nav-item">
                <span
                    data-bs-toggle="collapse"
                    data-bs-target="#cms-sublist"
                    @if($mainSegment === "cms") aria-expanded="true" @endif
                    class="nav-link d-flex justify-content-between align-items-center"
                >
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-newspaper"></i>
                        </span>
                        <span class="sidebar-text">{{ trans ('cms.module_name_plural') }}</span>
                    </span>

                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div
                    id="cms-sublist"
                    class="multi-level collapse @if($mainSegment === 'cms') show @endif"
                >
                    <ul class="flex-column nav">
                        @can($permissionSlugs["cms"]["list"])
                        <li class="nav-item  @if($routeName === 'admin.cms.index') active @endif ">
                            <a
                                target="_self"
                                href="{{ route('admin.cms.index') }}"
                                class="nav-link d-flex justify-content-between"
                            >
                                <span class="sidebar-text">{{ trans ('common.list') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can($permissionSlugs["cms"]["create"])
                        <li class="nav-item @if($routeName === 'admin.cms.create') active @endif">
                            <a
                                target="_self"
                                href="{{ route('admin.cms.create') }}"
                                class="nav-link d-flex justify-content-between"
                            >
                                <span class="sidebar-text">{{ trans ('common.create') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            @can($permissionSlugs["reviews"]["list"])
            <li class="nav-item">
                <a href="{{ route('admin.reviews.index') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <i style="font-size: 20px;" class="bi bi-person-check-fill"></i>
                    </span>
                    <span class="sidebar-text">{{ trans ('review.module_name_plural') }}</span>
                </a>
            </li>
            @endcan

            @canany([
                $permissionSlugs['countries']['list'],
                $permissionSlugs['countries']['create'],
                $permissionSlugs['states']['list'],
                $permissionSlugs['states']['create'],
                $permissionSlugs['cities']['list'],
                $permissionSlugs['cities']['create'],
            ])
            <li class="nav-item">
                <span
                    data-bs-toggle="collapse"
                    data-bs-target="#location-sublist"
                    class="nav-link d-flex justify-content-between align-items-center"
                    @if($mainSegment === 'countries' || $mainSegment === 'states' || $mainSegment === 'cities')
                        aria-expanded="true"
                    @endif
                >
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-pin-map-fill"></i>
                        </span>
                        <span class="sidebar-text">{{ trans ('common.location') }}</span>
                    </span>

                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div
                    id="location-sublist"
                    class="
                        multi-level
                        collapse
                        @if($mainSegment === 'countries' || $mainSegment === 'cities' || $mainSegment === 'states')
                            show
                        @endif"
                >
                    <ul class="flex-column nav">
                        @can($permissionSlugs['countries']['list'])
                        <li class="nav-item @if($routeName === 'admin.countries.index') active @endif">
                            <a
                                target="_self"
                                href="{{ route('admin.countries.index') }}"
                                class="nav-link d-flex justify-content-between"
                            >
                                <span class="sidebar-text">{{ trans ('country.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can($permissionSlugs['states']['list'])
                        <li class="nav-item @if($routeName === 'admin.states.index') active @endif">
                            <a
                                target="_self"
                                href="{{ route('admin.states.index') }}"
                                class="nav-link d-flex justify-content-between"
                            >
                                <span class="sidebar-text">{{ trans ('state.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can($permissionSlugs['cities']['list'])
                        <li class="nav-item @if($routeName === 'admin.cities.index') active @endif">
                            <a
                                target="_self"
                                href="{{ route('admin.cities.index') }}"
                                class="nav-link d-flex justify-content-between"
                            >
                                <span class="sidebar-text">{{ trans ('city.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            @can($permissionSlugs["audits"]["list"])
            <li class="nav-item">
                <a href="{{ route('admin.audits.index') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <i style="font-size: 20px;" class="bi bi-activity"></i>
                    </span>
                    <span class="sidebar-text">{{ trans ('audit.module_name_plural') }}</span>
                </a>
            </li>
            @endcan

            @canany([
                $permissionSlugs['specialities']['list'],
                $permissionSlugs['coaches']['list'],
            ])
            <li class="nav-item">
                <span data-bs-toggle="collapse" data-bs-target="#coach-management-sublist"
                    class="nav-link d-flex justify-content-between align-items-center"
                    @if ($mainSegment === 'coaches' || $mainSegment === 'specialities')
                        aria-expanded="true"
                    @endif>
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-person-circle"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('common.coach_management') }}</span>
                    </span>

                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div
                    class="multi-level collapse {{ $isCoachManagementOpen ? 'show' : '' }}"
                    id="coach-management-sublist"
                >
                    <ul class="flex-column nav">
                        @can($permissionSlugs['coaches']['list'])
                        <li class="nav-item @if (str_starts_with($routeName, 'admin.coaches.')) active @endif">
                            <a class="nav-link d-flex justify-content-between" target="_self"
                               href="{{ route('admin.coaches.index') }}">
                                <span class="sidebar-text">{{ trans('coach.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can($permissionSlugs['specialities']['list'])
                        <li class="nav-item @if ($routeName === 'admin.specialities.index') active @endif">
                            <a class="nav-link d-flex justify-content-between" target="_self"
                                href="{{ route('admin.specialities.index') }}">
                                <span class="sidebar-text">{{ trans('speciality.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            @canany([
                $permissionSlugs['affirmations']['list'],
                $permissionSlugs['affirmation-slots']['list'],
            ])
            <li class="nav-item">
                <span
                    data-bs-toggle="collapse"
                    data-bs-target="#affirmation-management-sublist"
                    class="nav-link d-flex justify-content-between align-items-center"
                    @if ($isAffirmationManagementOpen)
                        aria-expanded="true"
                    @endif
                >
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-chat-quote"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('common.affirmation_management') }}</span>
                    </span>

                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div
                    class="multi-level collapse {{ $isAffirmationManagementOpen ? 'show' : '' }}"
                    id="affirmation-management-sublist"
                >
                    <ul class="flex-column nav">
                        @can($permissionSlugs['affirmations']['list'])
                        <li
                            class="nav-item @if (
                                str_starts_with($routeName, 'admin.affirmations.')
                                || $routeName === 'admin.affirmation-slots.generate'
                            ) active @endif"
                        >
                            <a
                                class="nav-link d-flex justify-content-between"
                                target="_self"
                                href="{{ route('admin.affirmations.index') }}"
                            >
                                <span class="sidebar-text">{{ trans('affirmation.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can($permissionSlugs['affirmation-slots']['list'])
                        <li
                            class="nav-item @if (
                                str_starts_with($routeName, 'admin.affirmation-slots.')
                                && $routeName !== 'admin.affirmation-slots.generate'
                            ) active @endif"
                        >
                            <a
                                class="nav-link d-flex justify-content-between"
                                target="_self"
                                href="{{ route('admin.affirmation-slots.index') }}"
                            >
                                <span class="sidebar-text">{{ trans('affirmationSlot.module_name_plural') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcanany

            @canany([
                $permissionSlugs['resource-category']['list'],
                $permissionSlugs['resource-section']['list'],
                $permissionSlugs['resources']['list'],
            ])
            <li class="nav-item">
                <span data-bs-toggle="collapse" data-bs-target="#resource-management-sublist"
                    class="nav-link d-flex justify-content-between align-items-center"
                    @if (
                        str_starts_with($routeName, 'admin.resource-categories.')
                        || str_starts_with($routeName, 'admin.resource-sections.')
                        || str_starts_with($routeName, 'admin.resources.')
                    )
                        aria-expanded="true"
                    @endif
                >
                    <span>
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-file-earmark-text"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('common.resource_management') }}</span>
                    </span>

                    <span class="link-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </span>

                <div class="multi-level collapse  @if (str_starts_with($routeName, 'admin.resource-categories.')
                    || str_starts_with($routeName, 'admin.resource-sections.')
                    || str_starts_with($routeName, 'admin.resources.')) show
                    @endif "
                    id="resource-management-sublist" aria-expanded="false">
                    <ul class="flex-column nav">
                        <li
                            class="nav-item @if (
                                str_starts_with($routeName, 'admin.resource-categories.')
                            )
                                active
                            @endif"
                        >
                            <a class="nav-link d-flex justify-content-between" target="_self"
                               href="{{ route('admin.resource-categories.index') }}">
                                <span class="sidebar-text">{{ trans('resourceCategory.module_name_plural') }}</span>
                            </a>
                        </li>

                        <li
                            class="nav-item @if (
                                str_starts_with($routeName, 'admin.resource-sections.')
                            )
                                active
                            @endif"
                        >
                            <a class="nav-link d-flex justify-content-between" target="_self"
                                href="{{ route('admin.resource-sections.index') }}">
                                <span class="sidebar-text">{{ trans('resourceSection.module_name_plural') }}</span>
                            </a>
                        </li>
                        
                        <li class="nav-item  @if (str_starts_with($routeName, 'admin.resources.')) active @endif ">
                            <a class="nav-link d-flex justify-content-between" target="_self"
                                href="{{ route('admin.resources.index') }}">
                                <span class="sidebar-text">{{ trans('resources.module_name_plural') }}</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </li>
            @endcanany
            @canany([
                $permissionSlugs['front-users']['update'],
                $permissionSlugs['front-users']['list'],
                $permissionSlugs['reported-users']['list'],
                $permissionSlugs['blocked-users']['list'],
            ])
                <li class="nav-item">
                    <span data-bs-toggle="collapse" data-bs-target="#front-user-sublist"
                        class="nav-link d-flex justify-content-between align-items-center"
                        @if ($isUserManagementOpen) aria-expanded="true" @endif>
                        <span>
                            <span class="sidebar-icon">
                                <i style="font-size: 20px;" class="bi bi-person-fill"></i>
                            </span>
                            <span class="sidebar-text">{{ trans('front-user.module_name_plural') }}</span>
                        </span>

                        <span class="link-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </span>

                    <div class="multi-level collapse @if ($isUserManagementOpen) show @endif"
                        id="front-user-sublist">
                        <ul class="flex-column nav">
                            @can($permissionSlugs['front-users']['list'])
                                <li class="nav-item  @if ($routeName === 'admin.front-users.index') active @endif ">
                                    <a target="_self" href="{{ route('admin.front-users.index') }}"
                                        class="nav-link d-flex justify-content-between">
                                        <span class="sidebar-text">{{ trans('common.list') }}</span>
                                    </a>
                                </li>
                            @endcan
                            @can($permissionSlugs['reported-users']['list'])
                                <li class="nav-item @if (str_starts_with(
                                        $routeName, 'admin.reported-users.'
                                    )) active @endif">
                                    <a
                                        target="_self"
                                        href="{{ route('admin.reported-users.index') }}"
                                        class="nav-link d-flex justify-content-between"
                                    >
                                        <span class="sidebar-text">{{
                                            trans('reported-user.module_name_plural') }}
                                        </span>
                                    </a>
                                </li>
                            @endcan
                            @can($permissionSlugs['blocked-users']['list'])
                                <li class="nav-item @if (str_starts_with(
                                    $routeName, 'admin.blocked-users.'
                                    )) active @endif">
                                    <a
                                        target="_self"
                                        href="{{ route('admin.blocked-users.index') }}"
                                        class="nav-link d-flex justify-content-between"
                                    >
                                        <span class="sidebar-text">{{ trans('blocked-user.module_name_plural') }}</span>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endcanany

            @can($permissionSlugs['mood-history']['list'])
                <li class="nav-item @if (str_starts_with($routeName, 'admin.mood-history.')) active @endif">
                    <a href="{{ route('admin.mood-history.index') }}" class="nav-link">
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-emoji-smile"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('mood-history.module_name_plural') }}</span>
                    </a>
                </li>
            @endcan

            @can($permissionSlugs['templates']['list'])
                <li class="nav-item @if (str_starts_with((string) $routeName, 'admin.templates.')) active @endif">
                    <a href="{{ route('admin.templates.index') }}" class="nav-link">
                        <span class="sidebar-icon">
                            <i style="font-size: 20px;" class="bi bi-envelope-paper"></i>
                        </span>
                        <span class="sidebar-text">{{ trans('templates.module_name') }}</span>
                    </a>
                </li>
            @endcan
        
        </ul>
    </div>
</nav>
