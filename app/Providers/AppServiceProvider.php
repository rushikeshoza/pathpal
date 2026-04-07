<?php

namespace App\Providers;

use App\Contracts\AdminUserRepositoryContract;
use App\Contracts\ForgotPasswordInterface;
use App\Contracts\Frontend\IWorkshopRepository;
use App\Contracts\Frontend\IWorkshopService;
use App\Contracts\FrontLoginInterface;
use App\Contracts\GoogleLoginInterface;
use App\Contracts\IAdminUserBlockRepository;
use App\Contracts\IAdminUserBlockService;
use App\Contracts\IAdminUserReportRepository;
use App\Contracts\IAdminUserReportService;
use App\Contracts\IAdminWorkshopUpdateService;
use App\Contracts\IBlockUserService;
use App\Contracts\ICommunityRepository;
use App\Contracts\ICommunityService;
use App\Contracts\IPrivateMessageReadRepository;
use App\Contracts\IPrivateMessageWriteRepository;
use App\Contracts\IProfileRepository;
use App\Contracts\IProfileService;
use App\Contracts\IUserPreferenceRepository;
use App\Contracts\IUserPreferenceService;
use App\Contracts\IReportUserService;
use App\Contracts\IResourceAdminValidationService;
use App\Contracts\IResourceFileUploadService;
use App\Contracts\IResourceMediaPersistenceService;
use App\Contracts\IResourcePayloadBuilderService;
use App\Contracts\IResourceRepository;
use App\Contracts\IResourceService;
use App\Contracts\IResourceUploadDiskResolver;
use App\Contracts\IRememberMePrefillCookieService;
use App\Contracts\IAdminCsvExportService;
use App\Contracts\IAdminFrontUserKycUpdateService;
use App\Contracts\IMoodHistoryRepository;
use App\Contracts\IMoodHistoryService;
use App\Contracts\StripeService as StripeServiceContract;
use App\Contracts\IUserPhotoPresignedUrlService;
use App\Contracts\IWebhookService;
use App\Contracts\IWorkshopBookingService;
use App\Contracts\AdminSubscriptionPlanPricingServiceInterface;
use App\Contracts\IProfileBioService;
use App\Contracts\StripeSubscriptionPlanPricingClientInterface;
use App\Contracts\SubscriptionPlanAdminRepositoryInterface;
use App\Contracts\LoginServiceInterface;
use App\Contracts\LogoutServiceInterface;
use App\Contracts\ResetPasswordInterface;
use App\Contracts\WorkplaceEmployeeCsvImportCompletionNotifier as WorkplaceEmployeeCsvImportCompletionNotifierContract;
use App\Contracts\WorkplaceEmployeeCsvImportParser as WorkplaceEmployeeCsvImportParserContract;
use App\Contracts\WorkplaceEmployeeCsvImportService as WorkplaceEmployeeCsvImportServiceContract;
use App\Contracts\WorkplaceEmployeeRepository as WorkplaceEmployeeRepositoryContract;
use App\Contracts\WorkplaceEmployeeUserRepository as WorkplaceEmployeeUserRepositoryContract;
use App\Contracts\WorkplaceServiceInterface;
use App\Contracts\WorkplaceServicesRepositoryInterface;
use App\Contracts\WorkplaceServicesServiceInterface;
use App\Repositories\AdminUserBlockRepository;
use App\Repositories\AdminUserReportRepository;
use App\Repositories\AdminUserRepository;
use App\Repositories\CommunityRepository;
use App\Repositories\Frontend\WorkshopRepository;
use App\Repositories\PrivateMessageReadRepository;
use App\Repositories\PrivateMessageWriteRepository;
use App\Repositories\ProfileRepository;
use App\Repositories\UserPreferenceRepository;
use App\Repositories\ResourceRepository;
use App\Contracts\ITransactionRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\Admin\SubscriptionPlanAdminRepository;
use App\Repositories\WorkplaceEmployeeRepository;
use App\Repositories\WorkplaceEmployeeUserRepository;
use App\Repositories\WorkplaceServicesRepository;
use App\Repositories\MoodHistoryRepository;
use App\Services\AdminLoginService;
use App\Services\AdminLogoutService;
use App\Services\AdminUserBlockService;
use App\Services\AdminUserReportService;
use App\Services\AdminWorkshopUpdateService;
use App\Services\Auth\GoogleLoginService;
use App\Services\Auth\RememberMePrefillCookieService;
use App\Services\Community\BlockUserService;
use App\Services\Community\ReportUserService;
use App\Services\CommunityService;
use App\Services\FileUploadService;
use App\Services\LoggingService;
use App\Services\Profile\ProfileService;
use App\Services\UserPreferenceService;
use App\Support\HtmlContentSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use App\Services\Resource\ResourceAdminValidationService;
use App\Services\Resource\ResourceCreateService;
use App\Services\Resource\ResourceDeleteService;
use App\Services\Resource\ResourceFileDeleteService;
use App\Services\Resource\ResourceFileHelperService;
use App\Services\Resource\ResourceFileService;
use App\Services\Resource\ResourceFileUploadService;
use App\Services\Resource\ResourceInteractionService;
use App\Services\Resource\ResourceMediaPersistenceService;
use App\Services\Resource\ResourcePayloadBuilderService;
use App\Services\Resource\ResourceReadService;
use App\Services\Resource\ResourceUpdateService;
use App\Services\Resource\ResourceValidationService;
use App\Services\Resource\ResourceWriteService;
use App\Services\ResourceService;
use App\Services\ResourceUploadDiskResolver;
use App\Services\StripeService;
use App\Services\Admin\AdminCsvExportService;
use App\Services\Admin\AdminFrontUserKycUpdateService;
use App\Services\MoodHistory\MoodHistoryService;
use App\Services\Profile\ProfileBioService;
use App\Services\UserPhoto\UserPhotoPresignedUrlService;
use App\Services\Web\ForgotPasswordService;
use App\Services\Web\LoginService;
use App\Services\Web\ResetPasswordService;
use App\Services\WebhookService;
use App\Services\Stripe\StripeSubscriptionPlanPricingClient;
use App\Services\Subscription\AdminSubscriptionPlanPricingService;
use App\Services\Workplace\AdminWorkplaceServicesService;
use App\Services\Workplace\WorkplaceEmployeeCsvImportCompletionNotifierService as CsvImportCompletionNotifierService;
use App\Services\Workplace\WorkplaceEmployeeCsvImportService as WorkplaceEmployeeCsvImportServiceImpl;
use App\Services\Workplace\WorkplaceService;
use App\Services\Workshop\WorkshopService;
use App\Services\Workshop\WorkshopBookingService;
use App\Support\Workplace\WorkplaceEmployeeCsvImportParser as WorkplaceEmployeeCsvImportParserImpl;
use App\View\Composers\CommunitySidebarComposer;
use App\View\Composers\HeaderComposer;
use App\View\Composers\OnboardingSidebarComposer;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BaseView;
use Yajra\DataTables\Html\Builder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IRememberMePrefillCookieService::class, RememberMePrefillCookieService::class);

        $this->app->bind(LoginServiceInterface::class, AdminLoginService::class);
        $this->app->bind(LogoutServiceInterface::class, AdminLogoutService::class);
        $this->app->bind(FrontLoginInterface::class, LoginService::class);
        $this->app->bind(ForgotPasswordInterface::class, ForgotPasswordService::class);
        $this->app->bind(ResetPasswordInterface::class, ResetPasswordService::class);
        $this->app->bind(GoogleLoginInterface::class, GoogleLoginService::class);

        $this->app->bind(IWorkshopService::class, WorkshopService::class);
        $this->app->bind(IWorkshopRepository::class, WorkshopRepository::class);
        $this->app->bind(StripeServiceContract::class, StripeService::class);
        $this->app->bind(IWebhookService::class, WebhookService::class);
        $this->app->bind(IWorkshopBookingService::class, WorkshopBookingService::class);

        $this->app->bind('file-upload', function () {
            return $this->app->make(FileUploadService::class);
        });

        $this->app->singleton('logging', function () {
            return new LoggingService();
        });

        $this->app->singleton(HtmlSanitizer::class, function () {
            $config = (new HtmlSanitizerConfig())->allowSafeElements();

            return new HtmlSanitizer($config);
        });

        $this->app->singleton(HtmlContentSanitizer::class);

        $this->app->bind(WorkplaceServiceInterface::class, WorkplaceService::class);
        $this->app->bind(
            WorkplaceEmployeeRepositoryContract::class,
            WorkplaceEmployeeRepository::class,
        );
        $this->app->bind(
            WorkplaceEmployeeUserRepositoryContract::class,
            WorkplaceEmployeeUserRepository::class
        );
        $this->app->singleton(
            WorkplaceEmployeeCsvImportParserContract::class,
            WorkplaceEmployeeCsvImportParserImpl::class,
        );
        $this->app->bind(
            WorkplaceEmployeeCsvImportServiceContract::class,
            WorkplaceEmployeeCsvImportServiceImpl::class,
        );
        $this->app->bind(AdminUserRepositoryContract::class, AdminUserRepository::class);
        $this->app->bind(ITransactionRepository::class, TransactionRepository::class);
        $this->app->bind(
            WorkplaceEmployeeCsvImportCompletionNotifierContract::class,
            CsvImportCompletionNotifierService::class,
        );
        $this->app->bind(
            WorkplaceServicesServiceInterface::class,
            AdminWorkplaceServicesService::class
        );
        $this->app->bind(
            WorkplaceServicesRepositoryInterface::class,
            WorkplaceServicesRepository::class
        );
        $this->app->bind(
            IAdminWorkshopUpdateService::class,
            AdminWorkshopUpdateService::class
        );
        $this->app->bind(
            IResourceUploadDiskResolver::class,
            ResourceUploadDiskResolver::class
        );

        $this->app->bind(IResourceService::class, ResourceService::class);
        $this->app->bind(IResourceRepository::class, ResourceRepository::class);
        // Bind Workplace "My Services" (Admin)
        $this->app->bind(WorkplaceServicesServiceInterface::class, AdminWorkplaceServicesService::class);
        $this->app->bind(WorkplaceServicesRepositoryInterface::class, WorkplaceServicesRepository::class);

        // Bind Subscription Plans (Admin)
        $this->app->singleton(
            StripeSubscriptionPlanPricingClientInterface::class,
            function (): StripeSubscriptionPlanPricingClient {
                $secret = (string) config('services.stripe.secret');

                return new StripeSubscriptionPlanPricingClient($secret);
            },
        );
        $this->app->bind(SubscriptionPlanAdminRepositoryInterface::class, SubscriptionPlanAdminRepository::class);
        $this->app->bind(
            AdminSubscriptionPlanPricingServiceInterface::class,
            AdminSubscriptionPlanPricingService::class,
        );

        // Bind admin workshop update service
        $this->app->bind(IAdminWorkshopUpdateService::class, AdminWorkshopUpdateService::class);

        $this->app->bind(IResourceUploadDiskResolver::class, ResourceUploadDiskResolver::class);

        $this->app->bind(IResourceFileUploadService::class, ResourceFileUploadService::class);
        $this->app->bind(
            IResourceMediaPersistenceService::class,
            ResourceMediaPersistenceService::class
        );
        $this->app->bind(
            IResourceAdminValidationService::class,
            ResourceAdminValidationService::class
        );
        $this->app->bind(
            IResourcePayloadBuilderService::class,
            ResourcePayloadBuilderService::class
        );

        $this->app->bind(
            \App\Contracts\Resource\IResourceReadService::class,
            ResourceReadService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceWriteService::class,
            ResourceWriteService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceFileService::class,
            ResourceFileService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceInteractionService::class,
            ResourceInteractionService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceValidationService::class,
            ResourceValidationService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceCreateService::class,
            ResourceCreateService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceUpdateService::class,
            ResourceUpdateService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceDeleteService::class,
            ResourceDeleteService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceFileUploadService::class,
            ResourceFileUploadService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceFileDeleteService::class,
            ResourceFileDeleteService::class
        );
        $this->app->bind(
            \App\Contracts\Resource\IResourceFileHelperService::class,
            ResourceFileHelperService::class
        );

        $this->app->bind(
            IUserPhotoPresignedUrlService::class,
            UserPhotoPresignedUrlService::class
        );
        $this->app->bind(ICommunityService::class, CommunityService::class);
        $this->app->bind(ICommunityRepository::class, CommunityRepository::class);
        $this->app->bind(IBlockUserService::class, BlockUserService::class);
        $this->app->bind(IReportUserService::class, ReportUserService::class);
        $this->app->bind(
            IAdminUserReportRepository::class,
            AdminUserReportRepository::class
        );
        $this->app->bind(IAdminUserReportService::class, AdminUserReportService::class);
        $this->app->bind(
            IAdminUserBlockRepository::class,
            AdminUserBlockRepository::class
        );
        $this->app->bind(IAdminUserBlockService::class, AdminUserBlockService::class);

        // Bind Mood History (Workplace employees)
        $this->app->bind(IMoodHistoryRepository::class, MoodHistoryRepository::class);
        $this->app->bind(IMoodHistoryService::class, MoodHistoryService::class);
        $this->app->bind(IAdminCsvExportService::class, AdminCsvExportService::class);
        $this->app->bind(IAdminFrontUserKycUpdateService::class, AdminFrontUserKycUpdateService::class);
        $this->app->bind(
            IPrivateMessageReadRepository::class,
            PrivateMessageReadRepository::class
        );
        $this->app->bind(
            IPrivateMessageWriteRepository::class,
            PrivateMessageWriteRepository::class
        );

        $this->app->bind(IProfileService::class, ProfileService::class);
        $this->app->bind(IProfileRepository::class, ProfileRepository::class);

        $this->app->bind(IProfileBioService::class, ProfileBioService::class);

        $this->app->bind(IUserPreferenceService::class, UserPreferenceService::class);
        $this->app->bind(IUserPreferenceRepository::class, UserPreferenceRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Builder::useVite();

        Blade::anonymousComponentPath(
            resource_path('views/frontend/components'),
            'frontend'
        );

        View::composer(
            'frontend.onboarding.partials.sidebar',
            OnboardingSidebarComposer::class
        );

        View::composer('*', function (BaseView $view) {
            $name = $view->getName();

            if (str_contains($name, 'header')) {
                app(HeaderComposer::class)->compose($view);
            }

            if (str_contains($name, 'community.sidebar')) {
                app(CommunitySidebarComposer::class)->compose($view);
            }
        });
    }
}
