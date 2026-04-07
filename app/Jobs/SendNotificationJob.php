<?php

namespace App\Jobs;

use App\DTO\Notification\EmailDTO;
use App\DTO\Notification\PushNotificationDTO;
use App\DTO\Notification\SmsDTO;
use App\Factories\NotificationDispatchServiceFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Enums\NotificationTypeEnum;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $notificationDataDto;

    /**
     * Create a new job instance.
     *
     * @param int $type
     * @param array $data
     */
    public function __construct(PushNotificationDTO | SmsDTO | EmailDTO $notificationDataDto)
    {
        $this->notificationDataDto = $notificationDataDto;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $notificationServiceFactory = new NotificationDispatchServiceFactory();
            $notificationService = $notificationServiceFactory->create($this->notificationDataDto->type);

            $notificationService->send($this->notificationDataDto);
        } catch (\Exception $e) {
            Log::error("Failed to handle notification job for type {$this->notificationDataDto->type}: ".
            $e->getMessage(), [
                'data' => $this->notificationDataDto,
                'exception' => $e
            ]);
        }
    }
}
