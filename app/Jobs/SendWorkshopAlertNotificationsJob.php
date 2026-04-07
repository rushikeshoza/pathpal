<?php declare(strict_types=1);
// app/Jobs/SendWorkshopAlertNotificationsJob.php

namespace App\Jobs;

use App\DTO\Notification\EmailDTO;
use App\Models\Workshop;
use App\Models\WorkshopAlert;
use App\Services\EmailTemplateService;
use App\Services\Notification\EmailNotificationDispatchService;
use App\Services\Notification\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class SendWorkshopAlertNotificationsJob
 *
 * Job to send push/database/email notifications to all subscribed users.
 *
 * @package App\Jobs
 */
class SendWorkshopAlertNotificationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Workshop
     */
    private Workshop $workshop;

    /**
     * Create a new job instance.
     *
     * @param Workshop $workshop
     */
    public function __construct(Workshop $workshop)
    {
        $this->workshop = $workshop;
    }

    /**
     * Execute the job.
     *
     * @param  NotificationService $notificationService
     * @return void
     */
    public function handle(NotificationService $notificationService): void
    {
        try {
            $this->workshop->load('coach');

            $emailBody = $this->renderEmailBody();
            $workshopId = $this->workshop->id;
            WorkshopAlert::where('alert_type', 'workshop_alert')
                ->where(function ($q) use ($workshopId) {
                    $q->whereNull('last_notified_workshop_id')
                      ->orWhere('last_notified_workshop_id', '!=', $workshopId);
                })
                ->with('user')
                ->chunk(100, function ($alerts) use ($emailBody, $workshopId, $notificationService) {
                    foreach ($alerts as $alert) {
                        if (!$alert->user) {
                            continue;
                        }

                        // 1. Prepare and Send Multi-channel Notification (DB + Push)
                        $notificationData = $notificationService->prepareData(
                            'New Workshop Available!',
                            $this->workshop->title . ' is now open for booking.',
                            null, // Dynamic mapping will handle the URL later
                            [
                                'module'    => 'WORKSHOP',
                                'module_id' => $this->workshop->uuid,
                                'action'    => 'VIEW_DETAIL',
                            ]
                        );
                        $notificationService->send(
                            $alert->user,
                            'WORKSHOP_ALERT',
                            $notificationData
                        );
                        // 2. Email Notification
                        $this->sendAlertEmail($alert->user, $emailBody);

                        $alert->update([
                            'last_notified_workshop_id' => $workshopId,
                            'last_notified_at'          => now(),
                        ]);
                    }
                });
        } catch (Throwable $th) {
            Log::error(__('workshop.messages.notification_dispatch_failed') . ' ' . $th->getMessage());
        }
    }

    /**
     * Render the workshop alert email body from the DB template.
     *
     * @return string|null
     */
    private function renderEmailBody(): ?string
    {
        $templateService = app(EmailTemplateService::class);
        $template = $templateService->findByEmailType('workshop_new_alert');

        if (!$template) {
            Log::warning("Email template 'workshop_new_alert' not found.");
            return null;
        }

        $tz = $this->workshop->timezone ?? 'UTC';
        $localStart = $this->workshop->start_time->copy()->setTimezone($tz);

        $descriptionHtml = '';
        if (!empty($this->workshop->description)) {
            $descriptionHtml = '<tr><td style="padding: 5px 0; font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Description:</strong> '
                . e($this->workshop->description)
                . '</td></tr>';
        }

        $placeholders = [
            '{{workshop_title}}'       => $this->workshop->title,
            '{{facilitator_name}}'     => $this->workshop->coach->coach_name ?? 'Coach',
            '{{workshop_date}}'        => $localStart->format('M d, Y'),
            '{{workshop_time}}'        => $localStart->format('h:i A'),
            '{{timezone}}'             => $tz,
            '{{workshop_description}}' => $descriptionHtml,
            '{{workshop_url}}'         => route('frontend.workshops.detail', ['uuid' => $this->workshop->uuid]),
        ];

        $body = strtr($template->body, $placeholders);

        return view('frontend.emails.front-email-body', [
            'content' => $body,
            'subject' => strtr($template->subject, $placeholders),
        ])->render();
    }

    /**
     * Send workshop alert email to a user.
     *
     * @param  \App\Models\User $user
     * @param  string|null      $renderedBody
     * @return void
     */
    private function sendAlertEmail(\App\Models\User $user, ?string $renderedBody): void
    {
        if ($renderedBody === null) {
            return;
        }

        try {
            $subject = 'New Workshop Available: ' . $this->workshop->title;

            $emailDTO = new EmailDTO(
                [$user->email],
                $subject,
                $renderedBody
            );

            app(EmailNotificationDispatchService::class)->send($emailDTO);
        } catch (Throwable $th) {
            Log::error('Workshop alert email failed for user ' . $user->id . ': ' . $th->getMessage());
        }
    }
}
