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
    $consent = boolValue($data['consent'] ?? false);

    if (!$spam) {
        if ($name === '' || $email === '' || !$consent) {
            jsonResponse(422, ['ok' => false, 'error' => 'Required fields are missing']);
        }
        if (!isValidEmailAddress($email)) {
            jsonResponse(422, ['ok' => false, 'error' => 'Please enter a valid email']);
        }
        if (tooManySubmissions('brief', 6, 600)) {
            jsonResponse(200, ['ok' => true]);
        }
    }

    $integrations = $data['integrations'] ?? [];
    if (!is_array($integrations)) {
        $integrations = [];
    }

    $payload = [
        'projectName' => textValue($data['projectName'] ?? ''),
        'projectType' => textValue($data['projectType'] ?? ''),
        'projectGoal' => textValue($data['projectGoal'] ?? ''),
        'projectDescription' => textValue($data['projectDescription'] ?? ''),
        'companyName' => textValue($data['companyName'] ?? ''),
        'industry' => textValue($data['industry'] ?? ''),
        'hasExistingSite' => textValue($data['hasExistingSite'] ?? ''),
        'existingSiteUrl' => textValue($data['existingSiteUrl'] ?? ''),
        'productDescription' => textValue($data['productDescription'] ?? ''),
        'targetAudience' => textValue($data['targetAudience'] ?? ''),
        'geography' => textValue($data['geography'] ?? ''),
        'audienceChallenges' => textValue($data['audienceChallenges'] ?? ''),
        'mustHaveFeatures' => textValue($data['mustHaveFeatures'] ?? ''),
        'niceToHaveFeatures' => textValue($data['niceToHaveFeatures'] ?? ''),
        'integrations' => array_values(array_map(static fn ($v) => textValue($v), $integrations)),
        'otherIntegrations' => textValue($data['otherIntegrations'] ?? ''),
        'designReferences' => textValue($data['designReferences'] ?? ''),
        'brandMaterials' => textValue($data['brandMaterials'] ?? ''),
        'contentProvider' => textValue($data['contentProvider'] ?? ''),
        'preferredStack' => textValue($data['preferredStack'] ?? ''),
        'launchDate' => textValue($data['launchDate'] ?? ''),
        'budgetRange' => textValue($data['budgetRange'] ?? ''),
        'needSupport' => textValue($data['needSupport'] ?? ''),
        'name' => $name,
        'email' => $email,
        'phone' => textValue($data['phone'] ?? ''),
        'role' => textValue($data['role'] ?? ''),
        'howFoundUs' => textValue($data['howFoundUs'] ?? ''),
        'consent' => $consent,
        'marketingConsent' => boolValue($data['marketingConsent'] ?? false),
        'utm_source' => textValue($data['utm_source'] ?? ''),
        'utm_medium' => textValue($data['utm_medium'] ?? ''),
        'utm_campaign' => textValue($data['utm_campaign'] ?? ''),
        'utm_content' => textValue($data['utm_content'] ?? ''),
        'utm_term' => textValue($data['utm_term'] ?? ''),
        'referrer' => textValue($data['referrer'] ?? ($_SERVER['HTTP_REFERER'] ?? '')),
        'landing_page' => textValue($data['landing_page'] ?? ''),
    ];

    $record = [
        'type' => 'brief',
        'submitted_at' => gmdate('c'),
        'ip' => clientIp(),
        'spam' => $spam,
        'spam_reason' => $spamReason,
        'payload' => $payload,
    ];

    $saved = saveSubmissionToFile('brief', $record);
    if (!($saved['ok'] ?? false)) {
        appendSubmissionLog('Brief local save failed', [
            'error' => $saved['error'] ?? 'unknown',
            'email' => $email,
        ]);
    }

    $crm = postToCrm('brief', $payload, [
        'source' => 'meowmatrix.eu',
        'ip' => $record['ip'],
        'spam' => $spam,
        'spam_reason' => $spamReason,
        'submitted_at' => $record['submitted_at'],
    ]);
    if (!($crm['ok'] ?? false) && !($crm['skipped'] ?? false)) {
        appendSubmissionLog('Brief CRM ingest failed', [
            'error' => $crm['error'] ?? 'unknown',
            'status' => $crm['status'] ?? null,
            'email' => $email,
        ]);
    }

    $config = loadEuConfig();
    $notifySpam = boolValue($config['NOTIFY_SPAM_TELEGRAM'] ?? true);
    $telegram = ['ok' => false, 'skipped' => true];
    if (!$spam || $notifySpam) {
        $text = ($spam ? "⚠️ <b>Possible spam brief (EU)</b>\n" : "<b>New project brief (EU)</b>\n")
            . "\n<b>Project overview</b>\n"
            . 'Project name: ' . h($payload['projectName']) . "\n"
            . 'Project type: ' . h($payload['projectType']) . "\n"
            . 'Main goal: ' . h($payload['projectGoal']) . "\n"
            . 'Description: ' . h($payload['projectDescription']) . "\n"
            . "\n<b>Company & product</b>\n"
            . 'Company: ' . h($payload['companyName']) . "\n"
            . 'Industry: ' . h($payload['industry']) . "\n"
            . 'Existing site: ' . h($payload['hasExistingSite']) . "\n"
            . 'Existing URL: ' . h($payload['existingSiteUrl']) . "\n"
            . 'Product description: ' . h($payload['productDescription']) . "\n"
            . "\n<b>Audience</b>\n"
            . 'Target audience: ' . h($payload['targetAudience']) . "\n"
            . 'Geography: ' . h($payload['geography']) . "\n"
            . 'Challenges: ' . h($payload['audienceChallenges']) . "\n"
            . "\n<b>Scope & features</b>\n"
            . 'Must-have: ' . h($payload['mustHaveFeatures']) . "\n"
            . 'Nice-to-have: ' . h($payload['niceToHaveFeatures']) . "\n"
            . 'Integrations: ' . h(textValue($payload['integrations'])) . "\n"
            . 'Other integrations: ' . h($payload['otherIntegrations']) . "\n"
            . "\n<b>Design & content</b>\n"
            . 'References: ' . h($payload['designReferences']) . "\n"
            . 'Brand materials: ' . h($payload['brandMaterials']) . "\n"
            . 'Content provider: ' . h($payload['contentProvider']) . "\n"
            . "\n<b>Tech & timeline</b>\n"
            . 'Preferred stack: ' . h($payload['preferredStack']) . "\n"
            . 'Launch date: ' . h($payload['launchDate']) . "\n"
            . 'Budget: ' . h($payload['budgetRange']) . "\n"
            . 'Need support: ' . h($payload['needSupport']) . "\n"
            . "\n<b>Contact</b>\n"
            . 'Name: <b>' . h($name !== '' ? $name : '-') . "</b>\n"
            . 'Email: <b>' . h($email !== '' ? $email : '-') . "</b>\n"
            . 'Phone: ' . h($payload['phone'] !== '' ? $payload['phone'] : '-') . "\n"
            . 'Role: ' . h($payload['role']) . "\n"
            . 'How found us: ' . h($payload['howFoundUs']) . "\n"
            . 'Marketing: ' . ($payload['marketingConsent'] ? 'yes' : 'no') . "\n"
            . 'IP: ' . h($record['ip'] !== '' ? $record['ip'] : '-') . "\n"
            . 'Saved locally: ' . (($saved['ok'] ?? false) ? 'yes' : 'NO') . "\n"
            . 'CRM ingest: ' . (($crm['ok'] ?? false) ? 'yes' : (($crm['skipped'] ?? false) ? 'skipped' : 'failed'));

        $telegram = sendTelegramMessage($text);
        if (!($telegram['ok'] ?? false)) {
            appendSubmissionLog('Brief Telegram failed', [
                'error' => $telegram['error'] ?? 'unknown',
                'skipped' => $telegram['skipped'] ?? false,
                'email' => $email,
            ]);
        }
    }

    $mailBody = "New project brief (meowmatrix.eu)\n\n"
        . "Name: {$name}\nEmail: {$email}\nPhone: {$payload['phone']}\n"
        . "Company: {$payload['companyName']}\nProject: {$payload['projectName']}\n"
        . "Type: {$payload['projectType']}\nBudget: {$payload['budgetRange']}\n"
        . "Goal: {$payload['projectGoal']}\nDescription: {$payload['projectDescription']}\n"
        . 'Spam: ' . ($spam ? 'yes' : 'no') . "\nIP: {$record['ip']}\n";
    $mail = sendMailIfConfigured($spam ? '[EU spam] Project brief' : '[EU] Project brief', $mailBody);
    if (!($mail['ok'] ?? false) && !($mail['skipped'] ?? false)) {
        appendSubmissionLog('Brief email failed', [
            'error' => $mail['error'] ?? 'unknown',
            'email' => $email,
        ]);
    }

    if ($saved['ok'] ?? false) {
        jsonResponse(200, ['ok' => true]);
    }

    if ($telegram['ok'] ?? false) {
        jsonResponse(200, ['ok' => true]);
    }

    jsonResponse(500, ['ok' => false, 'error' => 'Failed to save brief']);
} catch (Throwable $e) {
    appendSubmissionLog('Brief handler exception', ['error' => $e->getMessage()]);
    jsonResponse(500, ['ok' => false, 'error' => 'Failed to send']);
}
