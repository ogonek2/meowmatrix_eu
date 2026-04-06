<?php
declare(strict_types=1);

require_once __DIR__ . '/telegram-common.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    jsonResponse(405, ['ok' => false, 'error' => 'Method not allowed']);
}

try {
    $data = readJsonBody();
    if (!$data) {
        $data = $_POST;
    }

    $name = textValue($data['name'] ?? '');
    $email = textValue($data['email'] ?? '');
    $phone = textValue($data['phone'] ?? '');
    $company = textValue($data['company'] ?? '');
    $service = textValue($data['service'] ?? '');
    $message = textValue($data['message'] ?? '');
    $consent = boolValue($data['consent'] ?? false);
    $marketing = boolValue($data['marketing'] ?? false);

    if ($name === '' || $email === '' || !$consent) {
        jsonResponse(422, ['ok' => false, 'error' => 'Required fields are missing']);
    }

    $text = "<b>New consultation request</b>\n"
      . "Name: <b>" . h($name) . "</b>\n"
      . "Email: <b>" . h($email) . "</b>\n"
      . "Phone: " . h($phone !== '' ? $phone : '-') . "\n"
      . "Company: " . h($company !== '' ? $company : '-') . "\n"
      . "Service: " . h($service !== '' ? $service : '-') . "\n"
      . "Message: " . h($message !== '' ? $message : '-') . "\n"
      . "Consent: " . ($consent ? 'yes' : 'no') . "\n"
      . "Marketing: " . ($marketing ? 'yes' : 'no');

    $result = sendTelegramMessage($text);
    if (!($result['ok'] ?? false)) {
        jsonResponse(500, ['ok' => false, 'error' => $result['error'] ?? 'Failed to send']);
    }

    jsonResponse(200, ['ok' => true]);
} catch (Throwable $e) {
    jsonResponse(500, ['ok' => false, 'error' => $e->getMessage()]);
}
