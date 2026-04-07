<?php declare(strict_types=1);
// app/Contracts/IWorkshopBookingService.php

namespace App\Contracts;

use App\Models\User;
use App\Models\Workshop;

/**
 * Interface IWorkshopBookingService
 *
 * Contract for workshop booking business logic.
 *
 * @package App\Contracts
 */
interface IWorkshopBookingService
{
    /**
     * Validate if a user is eligible to book a workshop (throws exception on failure).
     *
     * @param  Workshop  $workshop
     * @param  int       $userId
     * @return void
     * @throws \Exception
     */
    public function validateEligibility(Workshop $workshop, int $userId): void;

    /**
     * Check if a workshop has available capacity.
     *
     * @param  Workshop  $workshop
     * @return bool
     */
    public function hasCapacity(Workshop $workshop): bool;

    /**
     * Fulfill a workshop booking after successful payment.
     *
     * @param  int          $userId
     * @param  int          $workshopId
     * @param  string       $paymentIntentId
     * @param  float        $amount
     * @param  string|null  $sessionId
     * @param  string|null  $customerId
     * @return void
     * @throws \Exception
     */
    public function fulfillBooking(
        int $userId,
        int $workshopId,
        string $paymentIntentId,
        float $amount,
        ?string $sessionId = null,
        ?string $customerId = null
    ): void;


    /**
     * Book a free workshop using user credits.
     *
     * @param  int  $userId
     * @param  int  $workshopId
     * @return void
     * @throws \Exception
     */
    public function bookFreeWorkshop(int $userId, int $workshopId): void;

    /**
     * Send a booking confirmation email to the user.
     *
     * @param int $userId
     * @param int $workshopId
     * @return void
     */
    public function sendBookingConfirmationEmail(int $userId, int $workshopId): void;

    /**
     * Check if a user has attended a specific workshop.
     *
     * @param  int  $userId
     * @param  int  $workshopId
     * @return bool
     */
    public function hasAttended(int $userId, int $workshopId): bool;
}
