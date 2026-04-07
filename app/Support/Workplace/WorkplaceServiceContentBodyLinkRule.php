<?php declare(strict_types=1);

// app/Support/Workplace/WorkplaceServiceContentBodyLinkRule.php

namespace App\Support\Workplace;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Validates anchor href values inside workplace service HTML content (CKEditor body).
 */
final class WorkplaceServiceContentBodyLinkRule
{
    /**
     * @return string|null Translated error message, or null when all links are allowed.
     */
    public static function validate(string $html): ?string
    {
        if (trim($html) === '') {
            return null;
        }

        $dom = new DOMDocument();
        $useErrors = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($useErrors);

        $xpath = new DOMXPath($dom);

        /** @var \DOMNodeList $nodes */
        $nodes = $xpath->query('//a[@href]');

        foreach ($nodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $message = self::messageForHref(trim($node->getAttribute('href')));
            if ($message !== null) {
                return $message;
            }
        }

        return null;
    }

    /**
     * @return string|null Translated error or null if this href is allowed.
     */
    private static function messageForHref(string $href): ?string
    {
        if ($href === '' || $href === '#') {
            return null;
        }

        return self::classifyHrefViolation($href, strtolower($href));
    }

    /**
     * @return string|null
     */
    private static function classifyHrefViolation(string $href, string $lowerHref): ?string
    {
        $message = null;

        if (self::isDisallowedProtocol($lowerHref)) {
            $message = trans('workplace.services.validation.content_body_link_unsafe_protocol');
        } elseif (str_starts_with($href, '#')) {
            $message = null;
        } elseif (str_starts_with($lowerHref, 'mailto:')) {
            $message = self::mailtoMessageIfInvalid($href);
        } elseif (str_starts_with($lowerHref, 'tel:')) {
            $message = null;
        } elseif (str_starts_with($href, '//')) {
            $message = self::protocolRelativeMessage($href);
        } elseif (str_starts_with($lowerHref, 'http://') || str_starts_with($lowerHref, 'https://')) {
            $message = self::httpUrlMessageIfInvalid($href);
        } else {
            $message = trans('workplace.services.validation.content_body_link_must_be_absolute_url');
        }

        return $message;
    }

    private static function isDisallowedProtocol(string $lowerHref): bool
    {
        return str_starts_with($lowerHref, 'javascript:')
            || str_starts_with($lowerHref, 'data:')
            || str_starts_with($lowerHref, 'vbscript:');
    }

    /**
     * @return string|null
     */
    private static function mailtoMessageIfInvalid(string $href): ?string
    {
        $addr = substr($href, strlen('mailto:'));
        $addr = trim(rawurldecode(explode('?', $addr, 2)[0]));

        if ($addr === '' || filter_var($addr, FILTER_VALIDATE_EMAIL) !== false) {
            return null;
        }

        return trans('workplace.services.validation.content_body_link_invalid_mailto');
    }

    /**
     * @return string|null
     */
    private static function protocolRelativeMessage(string $href): ?string
    {
        $candidate = 'https:' . $href;

        return filter_var($candidate, FILTER_VALIDATE_URL) === false
            ? trans('workplace.services.validation.content_body_link_invalid_web_url')
            : null;
    }

    /**
     * @return string|null
     */
    private static function httpUrlMessageIfInvalid(string $href): ?string
    {
        return filter_var($href, FILTER_VALIDATE_URL) === false
            ? trans('workplace.services.validation.content_body_link_invalid_web_url')
            : null;
    }
}
