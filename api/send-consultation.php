<?php
declare(strict_types=1);

require_once __DIR__ . '/telegram-common.php';

rejectUnlessPost();

try {
    $data = readFormPayload();
    $spam = honeypotTriggered($data);
    $spamReason = $spam ? 'honeypot' : null;

    $name = textValue($data['name'] ?? '');
    $email = textValue($data['email'] ?? '');
    $phone = textValue($data['phone'] ?? '');
    $company = textValue($data['company'] ?? '');
    $service = textValue($data['service'] ?? '');
    $message = textValue($data['message'] ?? '');
    $consent = boolValue($data['consent'] ?? false);
    $marketing = boolValue($data['marketing'] ?? false);

    if (!$spam) {
        if ($name === '' || $email === '' || !$consent) {
            jsonResponse(422, ['ok' => false, 'error' => 'Required fields are missing']);
        }
        if (!isValidEmailAddress($email)) {
            jsonResponse(422, ['ok' => false, 'error' => 'Please enter a valid email']);
        }
        if (mb_strlen($name) > 190 || mb_strlen($email) > 190 || mb_strlen($message) > 5000) {
            jsonResponse(422, ['ok' => false, 'error' => 'One of the fields is too long']);
        }
        if (tooManySubmissions('consultation')) {
            jsonResponse(200, ['ok' => true]);
        }
    }

    $record = [
        'type' => 'consultation',
        'submitted_at' => gmdate('c'),
        'ip' => clientIp(),
        'spam' => $spam,
        'spam_reason' => $spamReason,
        'payload' => [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'company' => $company,
            'service' => $service,
            'message' => $message,
            'consent' => $consent,
            'marketing' => $marketing,
            'utm_source' => textValue($data['utm_source'] ?? ''),
            'utm_medium' => textValue($data['utm_medium'] ?? ''),
            'utm_campaign' => textValue($data['utm_campaign'] ?? ''),
            'utm_content' => textValue($data['utm_content'] ?? ''),
            'utm_term' => textValue($data['utm_term'] ?? ''),
            'referrer' => textValue($data['referrer'] ?? ($_SERVER['HTTP_REFERER'] ?? '')),
            'landing_page' => textValue($data['landing_page'] ?? ''),
        ],
    ];

    $saved = saveSubmissionToFile('consultation', $record);
    if (!($saved['ok'] ?? false)) {
        appendSubmissionLog('Consultation local save failed', [
            'error' => $saved['error'] ?? 'unknown',
            'email' => $email,
        ]);
    }

    $crm = postToCrm('consultation', $record['payload'], [
        'source' => 'meowmatrix.eu',
        'ip' => $record['ip'],
        'spam' => $spam,
        'spam_reason' => $spamReason,
        'submitted_at' => $record['submitted_at'],
    ]);
    if (!($crm['ok'] ?? false) && !($crm['skipped'] ?? false)) {
        appendSubmissionLog('Consultation CRM ingest failed', [
            'error' => $crm['error'] ?? 'unknown',
            'status' => $crm['status'] ?? null,
            'email' => $email,
        ]);
    }

    $config = loadEuConfig();
    $notifySpam = boolValue($config['NOTIFY_SPAM_TELEGRAM'] ?? true);
    $telegram = ['ok' => false, 'skipped' => true];
    if (!$spam || $notifySpam) {
        $text = ($spam ? "⚠️ <b>Possible spam consultation (EU)</b>\n" : "<b>New consultation request (EU)</b>\n")
            . 'Name: <b>' . h($name !== '' ? $name : '-') . "</b>\n"
            . 'Email: <b>' . h($email !== '' ? $email : '-') . "</b>\n"
            . 'Phone: ' . h($phone !== '' ? $phone : '-') . "\n"
            . 'Company: ' . h($company !== '' ? $company : '-') . "\n"
            . 'Service: ' . h($service !== '' ? $service : '-') . "\n"
            . 'Message: ' . h($message !== '' ? $message : '-') . "\n"
            . 'Consent: ' . ($consent ? 'yes' : 'no') . "\n"
            . 'Marketing: ' . ($marketing ? 'yes' : 'no') . "\n"
            . 'IP: ' . h($record['ip'] !== '' ? $record['ip'] : '-') . "\n"
            . 'Saved locally: ' . (($saved['ok'] ?? false) ? 'yes' : 'NO') . "\n"
            . 'CRM ingest: ' . (($crm['ok'] ?? false) ? 'yes' : (($crm['skipped'] ?? false) ? 'skipped' : 'failed'));

        $telegram = sendTelegramMessage($text);
        if (!($telegram['ok'] ?? false)) {
            appendSubmissionLog('Consultation Telegram failed', [
                'error' => $telegram['error'] ?? 'unknown',
                'skipped' => $telegram['skipped'] ?? false,
                'email' => $email,
            ]);
        }
    }

    $mailBody = "New consultation request (meowmatrix.eu)\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nCompany: {$company}\n"
        . "Service: {$service}\nMessage: {$message}\n"
        . 'Spam: ' . ($spam ? 'yes' : 'no') . "\nIP: {$record['ip']}\n";
    $mail = sendMailIfConfigured($spam ? '[EU spam] Consultation request' : '[EU] Consultation request', $mailBody);
    if (!($mail['ok'] ?? false) && !($mail['skipped'] ?? false)) {
        appendSubmissionLog('Consultation email failed', [
            'error' => $mail['error'] ?? 'unknown',
            'email' => $email,
        ]);
    }

    if ($saved['ok'] ?? false) {
        jsonResponse(200, ['ok' => true]);
    }

    // Local archive failed: still succeed if Telegram delivered, so the lead is not lost to the visitor.
    if (isset($telegram) && ($telegram['ok'] ?? false)) {
        jsonResponse(200, ['ok' => true]);
    }

    jsonResponse(500, ['ok' => false, 'error' => 'Failed to save consultation request']);
} catch (Throwable $e) {
    appendSubmissionLog('Consultation handler exception', ['error' => $e->getMessage()]);
    jsonResponse(500, ['ok' => false, 'error' => 'Failed to send']);
}
