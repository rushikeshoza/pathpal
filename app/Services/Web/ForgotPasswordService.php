<?php

namespace App\Services\Web;

use App\Contracts\ForgotPasswordInterface;
use App\DTO\Auth\ForgotPasswordDTO;
use App\DTO\Notification\EmailDTO;
use App\Exceptions\EmailTemplateNotFoundException;
use App\Repositories\UserRepository;
use App\Services\Notification\EmailNotificationDispatchService;
use App\Services\EmailTemplateService;
use Illuminate\Support\Str;

/**
 * Class ForgotPasswordService
 *
 * Service for handling forgot password requests.
 */
class ForgotPasswordService implements ForgotPasswordInterface
{
    /**
     * @param UserRepository $userRepository
     * @param EmailNotificationDispatchService $emailNotificationDispatchService
     * @param EmailTemplateService $emailTemplateService
     * @param Str $str
     */
    public function __construct(
        protected UserRepository $userRepository,
        protected EmailNotificationDispatchService $emailNotificationDispatchService,
        protected EmailTemplateService $emailTemplateService,
        protected Str $str
    ) {}

    /**
     * Send a password reset link to the specified email.
     *
     * @param ForgotPasswordDTO $forgotPasswordDTO
     * @return bool
     */
    public function sendResetLink(ForgotPasswordDTO $forgotPasswordDTO): bool
    {
        $user = $this->userRepository->findByEmail($forgotPasswordDTO->email);

        if (!$user) {
            return false;
        }

        $token = $this->str->random(60);
        $expiresAt = now()->addMinutes(20);

        $this->userRepository->updateByUuid($user->uuid, [
            'forgot_password_token' => $token,
            'forgot_password_expires_at' => $expiresAt,
            'forgot_password_sent_at' => now(),
        ]);

        $this->sendForgotPasswordEmail($user, $token);

        return true;
    }

    /**
     * Send forgot password email.
     *
     * @param mixed $user
     * @param string $token
     * @return void
     */
    protected function sendForgotPasswordEmail($user, string $token): void
    {
        $href = route('frontend.password.reset.token', ['token' => $token, 'email' => $user->email]);

        $template = $this->emailTemplateService->findByEmailType('front_user_forgot_password');

        if (!$template) {
            throw new EmailTemplateNotFoundException(trans('common.email_template_not_found'));
        }

        $content = view('frontend.emails.front-email-body', [
            'content' => strtr($template->body, ['{{href}}' => $href])
        ])->render();

        $emailDTO = new EmailDTO(
            [$user->email],
            $template->subject,
            $content,
        );
        $this->emailNotificationDispatchService->send($emailDTO);
    }
}
