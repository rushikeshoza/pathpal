<?php declare(strict_types=1);

// app/Support/Html/HtmlSanitizer.php

namespace App\Support\Html;

use HTMLPurifier;
use HTMLPurifier_Config;

/**
 * Centralized HTML sanitization utilities.
 *
 * Use a named profile method (e.g. email templates) to keep allowed tags consistent.
 */
final class HtmlSanitizer
{
    private const MAX_HTML_BYTES = 500_000;

    /**
     * Email template HTML sanitizer:
     * - allows common email markup (tables + inline styles)
     * - blocks <script>, event handlers, and javascript: URLs
     *
     * @param string $html
     * @return string
     */
    public static function emailTemplateBody(string $html): string
    {
        $input = mb_substr($html, 0, self::MAX_HTML_BYTES, 'UTF-8');

        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');
        $config->set('Core.Encoding', 'UTF-8');

        $config->set('HTML.AllowedElements', [
            'a', 'abbr', 'acronym',
            'b', 'strong', 'i', 'em', 'u',
            'p', 'br', 'hr',
            'span', 'div',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'ul', 'ol', 'li',
            'blockquote',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th',
            'img',
        ]);

        $config->set('HTML.AllowedAttributes', [
            '*.class',
            '*.style',
            '*.title',
            '*.align',
            'a.href',
            'a.target',
            'a.rel',
            'img.src',
            'img.alt',
            'img.width',
            'img.height',
            'table.width',
            'table.cellpadding',
            'table.cellspacing',
            'table.border',
            'table.role',
            'td.colspan',
            'td.rowspan',
            'th.colspan',
            'th.rowspan',
        ]);

        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);

        $config->set('CSS.AllowedProperties', [
            'background',
            'background-color',
            'border',
            'border-collapse',
            'border-color',
            'border-radius',
            'border-spacing',
            'border-style',
            'border-width',
            'color',
            'display',
            'font',
            'font-family',
            'font-size',
            'font-style',
            'font-weight',
            'height',
            'line-height',
            'margin',
            'margin-bottom',
            'margin-left',
            'margin-right',
            'margin-top',
            'max-width',
            'min-width',
            'padding',
            'padding-bottom',
            'padding-left',
            'padding-right',
            'padding-top',
            'text-align',
            'text-decoration',
            'vertical-align',
            'width',
        ]);

        $purifier = new HTMLPurifier($config);
        $sanitized = $purifier->purify($input);
        $sanitized = is_string($sanitized) ? $sanitized : '';

        return trim($sanitized);
    }
}

