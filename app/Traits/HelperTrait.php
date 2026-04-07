<?php declare(strict_types=1);
// app/Traits/HelperTrait.php

namespace App\Traits;

use Illuminate\Http\RedirectResponse;

/**
 * Trait HelperTrait
 *
 * Provides reusable helper methods for controllers.
 * 
 * @package App\Traits
 */
trait HelperTrait
{
    /**
     * Redirect to the previous URL without specific query parameters.
     *
     * @param  string  $message
     * @param  string  $type
     * @param  array   $paramsToRemove
     * @return RedirectResponse
     */
    protected function redirectClean(
        string $message,
        string $type = 'success',
        array $paramsToRemove = ['show_review', 'workshop_uuid'],
        string $targetUrl = null
    ): RedirectResponse {
        $previousUrl = $targetUrl ?: url()->previous();
        $queryArr    = [];
        $urlParts    = parse_url($previousUrl);

        if (isset($urlParts['query'])) {
            parse_str($urlParts['query'], $queryArr);
            foreach ($paramsToRemove as $param) {
                unset($queryArr[$param]);
            }
        }

        $cleanUrl = ($urlParts['scheme'] ?? 'http') . '://' . ($urlParts['host'] ?? 'localhost') .
                    (isset($urlParts['port']) ? ':' . $urlParts['port'] : '') .
                    ($urlParts['path'] ?? '/');

        if (!empty($queryArr)) {
            $cleanUrl .= '?' . http_build_query($queryArr);
        }

        return redirect()->to($cleanUrl)->with([$type => $message, 'auto_dismiss' => true]);
    }
}
