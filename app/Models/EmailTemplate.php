<?php declare(strict_types=1);

// app/Models/EmailTemplate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Predefined email templates (system-managed).
 */
class EmailTemplate extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var string
     */
    protected $connection = 'pgsql';

    /**
     * @var string
     */
    protected $table = 'email_template';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'subject',
        'email_type',
        'body',
    ];
}
