<?php declare(strict_types=1);
// app/Services/Workshop/WorkshopBookingService.php

namespace App\Services\Workshop;

use App\Contracts\IWorkshopBookingService;
use App\DTO\Notification\EmailDTO;
use App\Enums\DatabaseWorkshopBookingStatusEnum;

use App\Enums\WorkshopBookingTypeEnum;
use App\Exceptions\WorkshopException;
use App\Helpers\CalendarHelper;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopAlert;
use App\Repositories\Frontend\WorkshopBookingRepository;
use App\Contracts\Frontend\IWorkshopRepository;
use App\Repositories\Frontend\UserSubscriptionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class WorkshopBookingService
 *
 * Handles workshop booking business logic.
 *
 * @package App\Services\Workshop
 */
class WorkshopBookingService implements IWorkshopBookingService
{
    /** @var WorkshopBookingRepository */
    private WorkshopBookingRepository $bookingRepository;

    /** @var UserSubscriptionRepository */
    private UserSubscriptionRepository $userSubscriptionRepository;

    /** @var IWorkshopRepository */
    private IWorkshopRepository $workshopRepository;

    /** @var \App\Services\EmailTemplateService */
    private \App\Services\EmailTemplateService $emailTemplateService;

    /** @var \App\Services\Notification\EmailNotificationDispatchService */
    private \App\Services\Notification\EmailNotificationDispatchService $emailNotificationDispatchService;

    /**
     * @param  WorkshopBookingRepository   $bookingRepository
     * @param  UserSubscriptionRepository  $userSubscriptionRepository
     * @param  IWorkshopRepository          $workshopRepository
     * @param  \App\Services\EmailTemplateService $emailTemplateService
     * @param  \App\Services\Notification\EmailNotificationDispatchService $emailNotificationDispatchService
     */
    public function __construct(
        WorkshopBookingRepository $bookingRepository,
        UserSubscriptionRepository $userSubscriptionRepository,
        IWorkshopRepository $workshopRepository,
        \App\Services\EmailTemplateService $emailTemplateService,
        \App\Services\Notification\EmailNotificationDispatchService $emailNotificationDispatchService
        )
    {
        $this->bookingRepository = $bookingRepository;
        $this->userSubscriptionRepository = $userSubscriptionRepository;
        $this->workshopRepository = $workshopRepository;
        $this->emailTemplateService = $emailTemplateService;
        $this->emailNotificationDispatchService = $emailNotificationDispatchService;
    }

    /**
     * Validate if a user is eligible to book a workshop (throws exception on failure).
     *
     * @param  Workshop  $workshop
     * @param  int       $userId
     * @return void
     * @throws WorkshopException
     */
    public function validateEligibility(Workshop $workshop, int $userId): void
    {
        if ($workshop->end_time->isPast()) {
            throw new WorkshopException(__('workshop.messages.workshop_already_ended'));
        }

        if ($workshop->occupied_capacity >= $workshop->max_capacity) {
            throw new WorkshopException(__('workshop.messages.workshop_full'));
        }

        $alreadyBooked = $this->bookingRepository->exists(
            (int)$workshop->id,
            $userId,
            DatabaseWorkshopBookingStatusEnum::BOOKED->value
        );

        if ($alreadyBooked) {
            throw new WorkshopException(__('workshop.messages.workshop_already_booked'));
        }
    }

    /**
     * @inheritDoc
     */
    public function hasCapacity(Workshop $workshop): bool
    {
        return $workshop->occupied_capacity < $workshop->max_capacity;
    }

    /**
     * @param  int          $userId
     * @param  int          $workshopId
     * @param  string       $paymentIntentId
     * @param  float        $amount
     * @param  string|null  $sessionId
     * @param  string|null  $customerId
     * @throws WorkshopException
     */
    public function fulfillBooking(
        int $userId,
        int $workshopId,
        string $paymentIntentId,
        float $amount,
        ?string $sessionId = null,
        ?string $customerId = null
        ): void
    {
        // 1. Check if booking already exists for this payment intent (idempotency)
        if ($this->bookingRepository->existsByPaymentIntent($paymentIntentId)) {
            Log::info("Workshop booking already fulfilled for Payment Intent: " . $paymentIntentId);
            return;
        }

        DB::transaction(function () use ($userId, $workshopId, $paymentIntentId, $amount, $sessionId, $customerId) {
            /** @var Workshop $workshop */
            $workshop = $this->workshopRepository->findWithLock($workshopId);

            $this->createBookingRecord($workshop, $userId, [
                'booking_type' => WorkshopBookingTypeEnum::Paid->value,
                'stripe_payment_intent_id' => $paymentIntentId,
                'stripe_checkout_session_id' => $sessionId,
                'stripe_customer_id' => $customerId,
                'amount_paid' => $amount,
            ]);

            // Send confirmation email (queued)
            $this->sendBookingConfirmationEmail($userId, $workshopId);
        });
    }

    /**
     * Book a free workshop using available credits.
     *
     * @param  int  $userId
     * @param  int  $workshopId
     * @return void
     * @throws WorkshopException
     */
    public function bookFreeWorkshop(int $userId, int $workshopId): void
    {
        DB::transaction(function () use ($userId, $workshopId) {
            /** @var Workshop $workshop */
            $workshop = $this->workshopRepository->findWithLock($workshopId);

            // 1. Validate general eligibility
            $this->validateEligibility($workshop, $userId);

            // 3. Create FREE booking record
            $this->createBookingRecord($workshop, $userId, [
                'booking_type' => WorkshopBookingTypeEnum::Free->value,
                'amount_paid' => 0,
            ]);

            // 4. Deduct credit
            $this->userSubscriptionRepository->incrementFreeWorkshopsUsed($userId);

            // Send confirmation email (queued)
            $this->sendBookingConfirmationEmail($userId, $workshopId);
        });
    }

    /**
     * Private helper to create booking record and increment capacity.
     *
     * @param Workshop $workshop
     * @param int $userId
     * @param array $data
     * @return void
     */
    private function createBookingRecord(Workshop $workshop, int $userId, array $data): void
    {
        $activeSubscriptionId = $this->userSubscriptionRepository->getActiveSubscriptionId($userId);

        $this->bookingRepository->create(array_merge([
            'workshop_id' => $workshop->id,
            'user_id' => $userId,
            'user_subscription_id' => $activeSubscriptionId,
            'booked_at' => now(),
            'status' => DatabaseWorkshopBookingStatusEnum::BOOKED->value,
        ], $data));

        $workshop->increment('occupied_capacity');

        // Auto-unsubscribe from "Notify Me" alerts after booking
        WorkshopAlert::where('user_id', $userId)
            ->where('alert_type', 'workshop_alert')
            ->delete();
    }

    /**
     * Send a booking confirmation email to the user.
     *
     * @param int $userId
     * @param int $workshopId
     * @return void
     */
    public function sendBookingConfirmationEmail(int $userId, int $workshopId): void
    {
        try {
            $user = User::findOrFail($userId);
            $workshop = Workshop::with('coach')->findOrFail($workshopId);

            $template = $this->emailTemplateService->findByEmailType('workshop_booking_confirmation');
            if (!$template) {
                Log::warning("Email template 'workshop_booking_confirmation' not found.");
                return;
            }

            $tz = $workshop->timezone ?? 'UTC';
            // Use copy() to avoid modifying the model's start_time in place
            $localStartTime = $workshop->start_time->copy()->setTimezone($tz);
            $description = "Facilitator: " . ($workshop->coach->coach_name ?? 'Coach');
            if ($workshop->zoom_join_url) {
                $description .= "\n\nJoin Workshop: " . $workshop->zoom_join_url;
            }

            $placeholders = [
                '{{user_name}}' => $user->first_name,
                '{{workshop_title}}' => $workshop->title,
                '{{facilitator_name}}' => $workshop->coach->coach_name ?? 'Coach',
                '{{workshop_date}}' => $localStartTime->format('M d, Y'),
                '{{workshop_time}}' => $localStartTime->format('h:i A'),
                '{{timezone}}' => $tz,
                '{{duration}}' => (string)($workshop->duration_minutes
                    ?? $workshop->start_time->diffInMinutes($workshop->end_time)),
                '{{ics_url}}' => route('frontend.workshops.ics', $workshop->uuid),
                '{{google_url}}' => CalendarHelper::google(
                  $workshop->title,
                  $description,
                  $workshop->start_time,
                  $workshop->end_time
                ),
                '{{outlook_url}}' => CalendarHelper::outlook(
                  $workshop->title,
                  $description,
                  $workshop->start_time,
                  $workshop->end_time
                ),
            ];

            $body = strtr($template->body, $placeholders);
            $content = view('frontend.emails.front-email-body', [
                'content' => $body
            ])->render();

            $icsContent = CalendarHelper::ics(
                $workshop->title,
                $description,
                $workshop->start_time,
                $workshop->end_time,
                $tz
            );

            $emailDTO = new EmailDTO(
                [$user->email],
                strtr($template->subject, $placeholders),
                $content,
                null,
                null,
                [
                    'attachments' => [
                        [
                            'data' => $icsContent,
                            'name' => 'workshop-invite.ics',
                            'mime' => 'text/calendar',
                        ]
                    ]
                ]
            );

            $this->emailNotificationDispatchService->send($emailDTO);
        } catch (\Throwable $th) {
            Log::error("Failed to send workshop booking email: " . $th->getMessage());
        }
    }

    /**
     * Check if a user has attended a specific workshop.
     *
     * @param  int  $userId
     * @param  int  $workshopId
     * @return bool
     */
    public function hasAttended(int $userId, int $workshopId): bool
    {
        return $this->bookingRepository->exists(
            $workshopId,
            $userId,
            DatabaseWorkshopBookingStatusEnum::COMPLETED->value
        );
    }
}
