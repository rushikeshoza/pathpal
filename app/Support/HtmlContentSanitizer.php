<?php

declare(strict_types=1);

// app/Support/HtmlContentSanitizer.php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;

/**
 * Reusable HTML sanitizer for frontend-facing rich text (workplace content, CMS snippets, etc.).
 *
 * Uses Symfony's safe-element profile to strip scripts and other dangerous markup.
 */
final class HtmlContentSanitizer
{
    /**
     * @param HtmlSanitizer $sanitizer Symfony sanitizer; built in the container with safe elements only.
     */
    public function __construct(
        private readonly HtmlSanitizer $sanitizer
    ) {
    }

    /**
     * Strip unsafe markup before rendering HTML in the browser.
     *
     * @param string $html
     * @return string
     */
    public function sanitize(string $html): string
    {
        return $this->sanitizer->sanitize($html);
    }
}
