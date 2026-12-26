<?php

namespace App\Services;

use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FormSubmissionService
{
    /**
     * Persist first, then best-effort Telegram notify.
     * Visitor success depends only on local DB persistence.
     *
     * @param  array<string, mixed>  $payload
     */
    public function store(string $type, array $payload, Request $request, bool $spam = false, ?string $spamReason = null): FormSubmission
    {
        $submission = FormSubmission::query()->create([
            'type' => $type,
            'status' => $spam ? 'spam' : 'new',
            'name' => $payload['name'] ?? $payload['contact_person'] ?? null,
            'email' => $payload['email'] ?? $payload['contact_email'] ?? null,
            'phone' => $payload['phone'] ?? null,
            'company' => $payload['company'] ?? null,
            'payload' => $payload,
            'source' => 'meowmatrix.eu',
            'locale' => 'en',
            'page_url' => $payload['page_url'] ?? $request->headers->get('referer'),
            'utm_source' => $payload['utm_source'] ?? $request->input('utm_source'),
            'utm_medium' => $payload['utm_medium'] ?? $request->input('utm_medium'),
            'utm_campaign' => $payload['utm_campaign'] ?? $request->input('utm_campaign'),
            'referrer' => $request->headers->get('referer'),
            'ip' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'consent_privacy' => (bool) ($payload['consent_privacy'] ?? false),
            'consent_marketing' => (bool) ($payload['consent_marketing'] ?? false),
            'consented_at' => now(),
            'is_spam' => $spam,
            'spam_reason' => $spamReason,
        ]);

        if (! $spam) {
            $this->notifyTelegram($submission);
        }

        return $submission;
    }

    public function honeypotTriggered(array $data): bool
    {
        foreach (['website_url', 'fax_number', 'company_website'] as $field) {
            if (! empty($data[$field])) {
                return true;
            }
        }

        return false;
    }

    protected function notifyTelegram(FormSubmission $submission): void
    {
        $token = config('meowmatrix.telegram.bot_token');
        $chatId = config('meowmatrix.telegram.chat_id');

        if (! $token || ! $chatId) {
            return;
        }

        $payload = $submission->payload;
        $lines = [
            '<b>MEOWMATRIX.EU · '.strtoupper($submission->type).'</b>',
            'Name: '.e((string) $submission->name),
            'Email: '.e((string) $submission->email),
        ];

        if ($submission->phone) {
            $lines[] = 'Phone: '.e((string) $submission->phone);
        }
        if (! empty($payload['messenger'])) {
            $lines[] = 'Messenger: '.e((string) $payload['messenger']);
        }
        if ($submission->company) {
            $lines[] = 'Company: '.e((string) $submission->company);
        }
        if (! empty($payload['interest'])) {
            $lines[] = 'Interest: '.e((string) $payload['interest']);
        }
        if (! empty($payload['message'])) {
            $lines[] = 'Message: '.e((string) $payload['message']);
        }
        if ($submission->type === 'brief') {
            $lines[] = 'Budget: '.e((string) ($payload['budget'] ?? 'n/a'));
            $lines[] = 'Timeline: '.e((string) ($payload['timeline'] ?? 'n/a'));
        }

        $lines[] = 'ID: #'.$submission->id;

        try {
            $response = Http::withOptions([
                'verify' => (bool) config('meowmatrix.telegram.ssl_verify', true),
            ])->asForm()->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => implode("\n", $lines),
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);

            if ($response->successful()) {
                $submission->forceFill([
                    'telegram_sent' => true,
                    'telegram_error' => null,
                ])->save();
            } else {
                $submission->forceFill([
                    'telegram_sent' => false,
                    'telegram_error' => 'HTTP '.$response->status().': '.$response->body(),
                ])->save();
            }
        } catch (Throwable $e) {
            Log::warning('Telegram notify failed', [
                'submission_id' => $submission->id,
                'message' => $e->getMessage(),
            ]);
            $submission->forceFill([
                'telegram_sent' => false,
                'telegram_error' => $e->getMessage(),
            ])->save();
        }
    }
}
