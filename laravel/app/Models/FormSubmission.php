<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    protected $fillable = [
        'type',
        'status',
        'name',
        'email',
        'phone',
        'company',
        'payload',
        'source',
        'locale',
        'page_url',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'referrer',
        'ip',
        'user_agent',
        'consent_privacy',
        'consent_marketing',
        'consented_at',
        'is_spam',
        'spam_reason',
        'telegram_sent',
        'telegram_error',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'consent_privacy' => 'boolean',
            'consent_marketing' => 'boolean',
            'consented_at' => 'datetime',
            'is_spam' => 'boolean',
            'telegram_sent' => 'boolean',
        ];
    }
}
