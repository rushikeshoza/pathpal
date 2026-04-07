<?php

namespace App\Services\Zoom;

use App\Exceptions\ZoomServiceException;
use Illuminate\Http\Client\Factory;

class ZoomMeetingService
{
    private const MESSAGE_ZOOM_UNAVAILABLE = 'workshop.messages.zoom_unavailable';
    private const MESSAGE_ZOOM_CREATE_FAILED = 'workshop.messages.zoom_create_failed';
    private const MESSAGE_ZOOM_CREDENTIALS_MISSING = 'workshop.messages.zoom_credentials_missing';
    private const MESSAGE_ZOOM_TOKEN_FAILED = 'workshop.messages.zoom_token_failed';
    private const MESSAGE_ZOOM_TOKEN_INVALID = 'workshop.messages.zoom_token_invalid';

    private Factory $http;

    /**
     * ZoomMeetingService constructor.
     *
     * @param Factory $http The HTTP client factory instance.
     */
    public function __construct(Factory $http)
    {
        $this->http = $http;
    }

    /**
     * Assert Zoom connectivity for the configured credentials.
     *
     * @return void
     *
     * @throws ZoomServiceException
     */
    public function assertConnectivity(): void
    {
        $token = $this->getAccessToken();
        $baseUrl = rtrim(config('services.zoom.base_url'), '/');

        $response = $this->http->withToken($token)
            ->acceptJson()
            ->get($baseUrl . '/users/me');

        if (! $response->successful()) {
            $this->throwZoomError(
                'Zoom connectivity check failed',
                self::MESSAGE_ZOOM_UNAVAILABLE,
                $response->body()
            );
        }
    }

    /**
     * Create a Zoom meeting for the provided payload.
     *
     * @param array $payload The meeting payload.
     * @return array The meeting response payload.
     *
     * @throws ZoomServiceException
     */
    public function createMeeting(array $payload): array
    {
        $payload = $this->applyDefaultCloudRecording($payload);
        $token = $this->getAccessToken();
        $baseUrl = rtrim(config('services.zoom.base_url'), '/');

        $response = $this->http->withToken($token)
            ->acceptJson()
            ->post($baseUrl . '/users/me/meetings', $payload);

        if (! $response->successful()) {
            $this->throwZoomError(
                'Zoom meeting creation failed',
                self::MESSAGE_ZOOM_CREATE_FAILED,
                $response->body()
            );
        }

        return $response->json();
    }

    /**
     * DELETE a scheduled meeting (best-effort; logs failures; treats 404 as success).
     *
     * @param string|null $meetingId Zoom meeting id from create response.
     *
     * @return void
     */
    public function deleteMeetingBestEffort(?string $meetingId): void
    {
        if ($meetingId === null || $meetingId === '') {
            return;
        }

        try {
            $token = $this->getAccessToken();
            $baseUrl = rtrim(config('services.zoom.base_url'), '/');
            $response = $this->http->withToken($token)
                ->acceptJson()
                ->delete($baseUrl . '/meetings/' . rawurlencode($meetingId));
            if ($response->successful() || $response->status() === 404) {
                return;
            }

            app('logging')->logErr(
                new \Exception('Zoom meeting delete failed: ' . $response->body())
            );
        } catch (\Throwable $throwable) {
            app('logging')->logErr($throwable);
        }
    }

    /**
     * Ensure cloud recording is enabled in the Zoom payload.
     *
     * @param array $payload The meeting payload.
     * @return array The adjusted payload.
     */
    private function applyDefaultCloudRecording(array $payload): array
    {
        if (! isset($payload['settings']) || ! is_array($payload['settings'])) {
            $payload['settings'] = [];
        }

        if (empty($payload['settings']['auto_recording'])) {
            $payload['settings']['auto_recording'] = 'cloud';
        }

        return $payload;
    }

    /**
     * Retrieve a Zoom access token using account credentials.
     *
     * @return string The access token.
     *
     * @throws ZoomServiceException
     */
    private function getAccessToken(): string
    {
        $accountId = config('services.zoom.account_id');
        $clientId = config('services.zoom.client_id');
        $clientSecret = config('services.zoom.client_secret');
        $oauthUrl = config('services.zoom.oauth_url');

        if (! $accountId || ! $clientId || ! $clientSecret || ! $oauthUrl) {
            throw new ZoomServiceException(trans(self::MESSAGE_ZOOM_CREDENTIALS_MISSING));
        }

        $response = $this->http->withBasicAuth($clientId, $clientSecret)
            ->asForm()
            ->post($oauthUrl, [
                'grant_type' => 'account_credentials',
                'account_id' => $accountId,
            ]);

        if (! $response->successful()) {
            $this->throwZoomError(
                'Zoom token request failed',
                self::MESSAGE_ZOOM_TOKEN_FAILED,
                $response->body()
            );
        }

        $token = $response->json('access_token');
        if (empty($token)) {
            $this->throwZoomError(
                'Zoom token response invalid',
                self::MESSAGE_ZOOM_TOKEN_INVALID,
                $response->body()
            );
        }

        return $token;
    }

    /**
     * Build and throw a Zoom service exception with logging.
     *
     * @param string $technicalMessage The detailed error message for logs.
     * @param string $translationKey The translation key for user-facing errors.
     * @param string|null $responseBody The raw response body, if available.
     * @return never
     *
     * @throws ZoomServiceException
     */
    private function throwZoomError(
        string $technicalMessage,
        string $translationKey,
        ?string $responseBody = null
    ): never {
        $message = $technicalMessage;
        if ($responseBody !== null && $responseBody !== '') {
            $message .= ': ' . $responseBody;
        }

        app('logging')->logErr(new \Exception($message));

        throw new ZoomServiceException(trans($translationKey));
    }
}
