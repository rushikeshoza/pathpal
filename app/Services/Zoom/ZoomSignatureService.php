<?php declare(strict_types=1);
// app/Services/Zoom/ZoomSignatureService.php

namespace App\Services\Zoom;

use Firebase\JWT\JWT;
use App\Exceptions\WorkshopException;

/**
 * Class ZoomSignatureService
 *
 * Service for generating Zoom Meeting SDK signatures.
 *
 * @package App\Services\Zoom
 */
class ZoomSignatureService
{
    /**
     * Generate a signature for Zoom Meeting SDK.
     *
     * @param string $meetingNumber
     * @param int    $role 0 for attendee, 1 for host.
     * @return string
     */
    public function generateSignature($meetingNumber, $role = 0): string
    {
        $sdkKey = (string)config('services.zoom.sdk_key');
        $sdkSecret = (string)config('services.zoom.sdk_secret');

        if (empty($sdkKey) || empty($sdkSecret)) {
            throw new WorkshopException(__('workshop.messages.zoom_credentials_missing'));
        }

        $iat = time() - 30;
        $exp = $iat + 86400; // 24 hours

        $payload = [
            'sdkKey' => $sdkKey,
            'mn' => $meetingNumber,
            'role' => (int)$role,
            'iat' => $iat,
            'exp' => $exp,
            'tokenExp' => $exp
        ];

        return JWT::encode($payload, $sdkSecret, 'HS256');
    }
}
