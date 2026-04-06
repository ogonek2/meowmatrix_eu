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
    $consent = boolValue($data['consent'] ?? false);

    if ($name === '' || $email === '' || !$consent) {
        jsonResponse(422, ['ok' => false, 'error' => 'Required fields are missing']);
    }

    $integrations = $data['integrations'] ?? [];
    if (!is_array($integrations)) {
        $integrations = [];
    }

    $text = "<b>New project brief</b>\n"
      . "\n<b>Project overview</b>\n"
      . "Project name: " . h(textValue($data['projectName'] ?? '')) . "\n"
      . "Project type: " . h(textValue($data['projectType'] ?? '')) . "\n"
      . "Main goal: " . h(textValue($data['projectGoal'] ?? '')) . "\n"
      . "Description: " . h(textValue($data['projectDescription'] ?? '')) . "\n"
      . "\n<b>Company & product</b>\n"
      . "Company: " . h(textValue($data['companyName'] ?? '')) . "\n"
      . "Industry: " . h(textValue($data['industry'] ?? '')) . "\n"
      . "Existing site: " . h(textValue($data['hasExistingSite'] ?? '')) . "\n"
      . "Existing URL: " . h(textValue($data['existingSiteUrl'] ?? '')) . "\n"
      . "Product description: " . h(textValue($data['productDescription'] ?? '')) . "\n"
      . "\n<b>Audience</b>\n"
      . "Target audience: " . h(textValue($data['targetAudience'] ?? '')) . "\n"
      . "Geography: " . h(textValue($data['geography'] ?? '')) . "\n"
      . "Challenges: " . h(textValue($data['audienceChallenges'] ?? '')) . "\n"
      . "\n<b>Scope & features</b>\n"
      . "Must-have: " . h(textValue($data['mustHaveFeatures'] ?? '')) . "\n"
      . "Nice-to-have: " . h(textValue($data['niceToHaveFeatures'] ?? '')) . "\n"
      . "Integrations: " . h(textValue($integrations)) . "\n"
      . "Other integrations: " . h(textValue($data['otherIntegrations'] ?? '')) . "\n"
      . "\n<b>Design & content</b>\n"
      . "References: " . h(textValue($data['designReferences'] ?? '')) . "\n"
      . "Brand materials: " . h(textValue($data['brandMaterials'] ?? '')) . "\n"
      . "Content provider: " . h(textValue($data['contentProvider'] ?? '')) . "\n"
      . "\n<b>Tech & timeline</b>\n"
      . "Preferred stack: " . h(textValue($data['preferredStack'] ?? '')) . "\n"
      . "Launch date: " . h(textValue($data['launchDate'] ?? '')) . "\n"
      . "Budget: " . h(textValue($data['budgetRange'] ?? '')) . "\n"
      . "Need support: " . h(textValue($data['needSupport'] ?? '')) . "\n"
      . "\n<b>Contact</b>\n"
      . "Name: <b>" . h($name) . "</b>\n"
      . "Email: <b>" . h($email) . "</b>\n"
      . "Phone: " . h(textValue($data['phone'] ?? '')) . "\n"
      . "Role: " . h(textValue($data['role'] ?? '')) . "\n"
      . "How found us: " . h(textValue($data['howFoundUs'] ?? '')) . "\n"
      . "Marketing: " . (boolValue($data['marketingConsent'] ?? false) ? 'yes' : 'no');

    $result = sendTelegramMessage($text);
    if (!($result['ok'] ?? false)) {
        jsonResponse(500, ['ok' => false, 'error' => $result['error'] ?? 'Failed to send']);
    }

    jsonResponse(200, ['ok' => true]);
} catch (Throwable $e) {
    jsonResponse(500, ['ok' => false, 'error' => $e->getMessage()]);
}
