<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function loadEnv(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }

    $data = [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $value = trim($parts[1]);
        $data[$key] = trim($value, "\"'");
    }

    return $data;
}

function getTelegramConfig(): array
{
    $root = dirname(__DIR__);
    $env = loadEnv($root . DIRECTORY_SEPARATOR . '.env');

    $token = $env['TELEGRAM_BOT_TOKEN'] ?? '';
    $chatId = $env['TELEGRAM_CHAT_ID'] ?? '';

    if ($token === '' || $chatId === '') {
        throw new RuntimeException('Telegram credentials are not configured in .env');
    }

    return [$token, $chatId];
}

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function textValue(mixed $value): string
{
    if (is_array($value)) {
        return implode(', ', array_map(static fn($v) => (string)$v, $value));
    }
    return trim((string)$value);
}

function boolValue(mixed $value): bool
{
    if (is_bool($value)) {
        return $value;
    }
    $v = strtolower(trim((string)$value));
    return in_array($v, ['1', 'true', 'yes', 'on'], true);
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sendTelegramMessage(string $message): array
{
    [$token, $chatId] = getTelegramConfig();

    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $payload = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true,
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        return ['ok' => false, 'error' => 'Curl error: ' . $curlError];
    }

    $decoded = json_decode($response, true);
    if ($httpCode >= 400 || !is_array($decoded) || !($decoded['ok'] ?? false)) {
        return ['ok' => false, 'error' => 'Telegram API error', 'response' => $response];
    }

    return ['ok' => true];
}

function jsonResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
