<?php declare(strict_types=1);

// app/Support/Admin/SystemEmailTemplateLabels.php

namespace App\Support\Admin;

use Illuminate\Support\Str;

/**
 * Human-readable labels for predefined email_template.email_type values.
 */
final class SystemEmailTemplateLabels
{
    /**
     * @return string
     */
    public static function templateName(string $emailType): string
    {
        $key = 'templates.email_types.' . $emailType . '.name';
        $translated = trans($key);

        return $translated !== $key
            ? $translated
            : Str::headline(str_replace('_', ' ', $emailType));
    }
}
