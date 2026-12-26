<?php
declare(strict_types=1);

/**
 * Shared helpers for meowmatrix.eu form handlers.
 * Secrets live in config.local.php, environment variables, or an adjacent .env — never in git.
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function euHandlerDir(): string
{
    return __DIR__;
}

function euSiteRoot(): string
{
    $dir = euHandlerDir();
    $parent = dirname($dir);

    return basename($dir) === 'api' ? $parent : $dir;
}

/**
 * @return array<string, mixed>
 */
function loadEuConfig(): array
{
    static $cached = null;
    if (is_array($cached)) {
        return $cached;
    }

    $config = [
        'TELEGRAM_BOT_TOKEN' => '',
        'TELEGRAM_CHAT_ID' => '',
        'TELEGRAM_SSL_VERIFY' => true,
        'CRM_INGEST_URL' => '',
        'CRM_INGEST_TOKEN' => '',
        'MAIL_TO' => '',
        'MAIL_FROM' => 'noreply@meowmatrix.eu',
        'NOTIFY_SPAM_TELEGRAM' => true,
    ];

    foreach (euEnvCandidatePaths() as $envPath) {
        $parsed = parseSimpleEnvFile($envPath);
        foreach ($parsed as $key => $value) {
            if (array_key_exists($key, $config) && $value !== '') {
                $config[$key] = $value;
            }
        }
    }

    foreach (array_keys($config) as $key) {
        $fromEnv = getenv($key);
        if ($fromEnv !== false && $fromEnv !== '') {
            $config[$key] = $fromEnv;
        } elseif (isset($_ENV[$key]) && (string) $_ENV[$key] !== '') {
            $config[$key] = (string) $_ENV[$key];
        } elseif (isset($_SERVER[$key]) && is_string($_SERVER[$key]) && $_SERVER[$key] !== '') {
            $config[$key] = $_SERVER[$key];
        }
    }

    foreach (euLocalConfigCandidatePaths() as $localPath) {
        if (!is_file($localPath)) {
            continue;
        }
        $local = include $localPath;
        if (!is_array($local)) {
            continue;
        }
        foreach ($local as $key => $value) {
            if (!is_string($key) || $value === null || $value === '') {
                continue;
            }
            $config[$key] = $value;
        }
        break;
    }

    $config['TELEGRAM_SSL_VERIFY'] = boolValue($config['TELEGRAM_SSL_VERIFY'] ?? true);
    $config['NOTIFY_SPAM_TELEGRAM'] = boolValue($config['NOTIFY_SPAM_TELEGRAM'] ?? true);

    $cached = $config;

    return $cached;
}

/**
 * @return list<string>
 */
function euEnvCandidatePaths(): array
{
    return array_values(array_unique([
        euHandlerDir() . DIRECTORY_SEPARATOR . '.env',
        euSiteRoot() . DIRECTORY_SEPARATOR . '.env',
    ]));
}

/**
 * @return list<string>
 */
function euLocalConfigCandidatePaths(): array
{
    return array_values(array_unique([
        euHandlerDir() . DIRECTORY_SEPARATOR . 'config.local.php',
        euSiteRoot() . DIRECTORY_SEPARATOR . 'config.local.php',
    ]));
}

/**
 * @return array<string, string>
 */
function parseSimpleEnvFile(string $path): array
{
    if (!is_file($path) || !is_readable($path)) {
        return [];
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return [];
    }

    $data = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_starts_with($line, 'export ')) {
            $line = trim(substr($line, 7));
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $value = trim($parts[1]);
        if ($key === '') {
            continue;
        }
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        $data[$key] = $value;
    }

    return $data;
}

function jsonResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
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
        $flat = [];
        foreach ($value as $item) {
            if (is_array($item)) {
                $flat[] = textValue($item);
            } else {
                $flat[] = trim((string) $item);
            }
        }

        return implode(', ', array_filter($flat, static fn ($v) => $v !== ''));
    }
    if (is_bool($value)) {
        return $value ? 'yes' : 'no';
    }
    if ($value === null) {
        return '';
    }

    return trim((string) $value);
}

function boolValue(mixed $value): bool
{
    if (is_bool($value)) {
        return $value;
    }
    if (is_int($value) || is_float($value)) {
        return (int) $value === 1;
    }
    $v = strtolower(trim((string) $value));

    return in_array($v, ['1', 'true', 'yes', 'on'], true);
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function clientIp(): string
{
    $candidates = [
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
        $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
    ];
    foreach ($candidates as $candidate) {
        $candidate = trim((string) $candidate);
        if ($candidate === '') {
            continue;
        }
        if (str_contains($candidate, ',')) {
            $candidate = trim(explode(',', $candidate)[0]);
        }
        if (filter_var($candidate, FILTER_VALIDATE_IP)) {
            return $candidate;
        }
    }

    return '';
}

function isValidEmailAddress(string $email): bool
{
    return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hidden fields that humans never fill. Current EU forms do not send these yet;
 * handlers still honour them so a later frontend patch starts working immediately.
 *
 * @param array<string, mixed> $data
 */
function honeypotTriggered(array $data): bool
{
    foreach (['website', 'company_url', 'fax', '_hp', 'hp_field'] as $field) {
        if (textValue($data[$field] ?? '') !== '') {
            return true;
        }
    }

    return false;
}

function submissionsDirectory(): string
{
    $candidates = [
        euSiteRoot() . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'submissions',
        euHandlerDir() . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'submissions',
    ];

    foreach ($candidates as $dir) {
        if (is_dir($dir) && is_writable($dir)) {
            return $dir;
        }
    }

    foreach ($candidates as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            protectStorageDirectory(dirname($dir));
            protectStorageDirectory($dir);

            return $dir;
        }
    }

    return $candidates[0];
}

function logsDirectory(): string
{
    $submissions = submissionsDirectory();
    $dir = dirname($submissions) . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    protectStorageDirectory($dir);

    return $dir;
}

function protectStorageDirectory(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $htaccess = $dir . DIRECTORY_SEPARATOR . '.htaccess';
    if (!is_file($htaccess)) {
        @file_put_contents($htaccess, "Require all denied\nDeny from all\n");
    }
    $index = $dir . DIRECTORY_SEPARATOR . 'index.html';
    if (!is_file($index)) {
        @file_put_contents($index, '');
    }
}

function appendSubmissionLog(string $message, array $context = []): void
{
    $dir = logsDirectory();
    if (!is_dir($dir) || !is_writable($dir)) {
        error_log('[meowmatrix-eu] ' . $message . ' ' . json_encode($context, JSON_UNESCAPED_UNICODE));

        return;
    }

    $line = json_encode([
        'ts' => gmdate('c'),
        'message' => $message,
        'context' => $context,
        'ip' => clientIp(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $file = $dir . DIRECTORY_SEPARATOR . 'forms-' . gmdate('Y-m') . '.log';
    @file_put_contents($file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/**
 * Persist one JSON line. Returns ['ok' => bool, 'path' => string, 'error' => ?string].
 *
 * @param array<string, mixed> $record
 * @return array{ok: bool, path: string, error: ?string}
 */
function saveSubmissionToFile(string $kind, array $record): array
{
    $kind = $kind === 'brief' ? 'briefs' : 'consultations';
    $dir = submissionsDirectory();
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        $error = 'Cannot create submissions directory';
        appendSubmissionLog($error, ['dir' => $dir]);

        return ['ok' => false, 'path' => $dir, 'error' => $error];
    }
    if (!is_writable($dir)) {
        $error = 'Submissions directory is not writable';
        appendSubmissionLog($error, ['dir' => $dir]);

        return ['ok' => false, 'path' => $dir, 'error' => $error];
    }

    protectStorageDirectory(dirname($dir));
    protectStorageDirectory($dir);

    $path = $dir . DIRECTORY_SEPARATOR . $kind . '-' . gmdate('Y-m') . '.jsonl';
    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($line === false) {
        $error = 'Failed to encode submission JSON';
        appendSubmissionLog($error, ['kind' => $kind]);

        return ['ok' => false, 'path' => $path, 'error' => $error];
    }

    $written = @file_put_contents($path, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    if ($written === false) {
        $error = 'Failed to write submission file';
        appendSubmissionLog($error, ['path' => $path]);

        return ['ok' => false, 'path' => $path, 'error' => $error];
    }

    return ['ok' => true, 'path' => $path, 'error' => null];
}

/**
 * @return array{ok: bool, error?: string, skipped?: bool}
 */
function sendTelegramMessage(string $message): array
{
    $config = loadEuConfig();
    $token = trim((string) ($config['TELEGRAM_BOT_TOKEN'] ?? ''));
    $chatId = trim((string) ($config['TELEGRAM_CHAT_ID'] ?? ''));

    if ($token === '' || $chatId === '') {
        return ['ok' => false, 'error' => 'Telegram credentials are not configured', 'skipped' => true];
    }

    $url = 'https://api.telegram.org/bot' . $token . '/sendMessage';
    $payload = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true,
    ];

    $verifySsl = boolValue($config['TELEGRAM_SSL_VERIFY'] ?? true);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verifySsl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $verifySsl ? 2 : 0);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'error' => 'Curl error: ' . $curlError];
        }
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($payload),
                'timeout' => 20,
            ],
            'ssl' => [
                'verify_peer' => $verifySsl,
                'verify_peer_name' => $verifySsl,
            ],
        ]);
        $response = @file_get_contents($url, false, $context);
        $httpCode = 0;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $httpCode = (int) $m[1];
        }
        if ($response === false) {
            return ['ok' => false, 'error' => 'HTTP request to Telegram failed'];
        }
    }

    $decoded = json_decode((string) $response, true);
    if ($httpCode >= 400 || !is_array($decoded) || !($decoded['ok'] ?? false)) {
        return ['ok' => false, 'error' => 'Telegram API error', 'response' => is_string($response) ? substr($response, 0, 500) : ''];
    }

    return ['ok' => true];
}

/**
 * POST a lead to CRM ingest. Failures are returned, never thrown.
 *
 * @param array<string, mixed> $payload
 * @param array<string, mixed> $meta
 * @return array{ok: bool, skipped?: bool, error?: string, status?: int, body?: mixed}
 */
function postToCrm(string $type, array $payload, array $meta = []): array
{
    $config = loadEuConfig();
    $url = trim((string) ($config['CRM_INGEST_URL'] ?? ''));
    $token = trim((string) ($config['CRM_INGEST_TOKEN'] ?? ''));

    if ($url === '' || $token === '') {
        return ['ok' => false, 'skipped' => true, 'error' => 'CRM ingest is not configured'];
    }

    $body = json_encode([
        'type' => $type,
        'payload' => $payload,
        'source' => $meta['source'] ?? 'meowmatrix.eu',
        'ip' => $meta['ip'] ?? clientIp(),
        'spam' => (bool) ($meta['spam'] ?? false),
        'spam_reason' => $meta['spam_reason'] ?? null,
        'submitted_at' => $meta['submitted_at'] ?? gmdate('c'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($body === false) {
        return ['ok' => false, 'error' => 'Failed to encode CRM payload'];
    }

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-EU-Ingest-Token: ' . $token,
        'Authorization: Bearer ' . $token,
    ];

    $verifySsl = true;
    $response = false;
    $httpCode = 0;
    $error = '';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verifySsl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers) . "\r\n",
                'content' => $body,
                'timeout' => 15,
                'ignore_errors' => true,
            ],
        ]);
        $response = @file_get_contents($url, false, $context);
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $httpCode = (int) $m[1];
        }
        if ($response === false) {
            $error = 'HTTP request to CRM failed';
        }
    }

    if ($response === false) {
        return ['ok' => false, 'error' => $error !== '' ? $error : 'CRM ingest request failed', 'status' => $httpCode];
    }

    $decoded = json_decode((string) $response, true);
    $ok = $httpCode >= 200 && $httpCode < 300 && is_array($decoded) && (($decoded['ok'] ?? $decoded['success'] ?? false) === true);

    if (!$ok) {
        return [
            'ok' => false,
            'error' => 'CRM ingest rejected the submission',
            'status' => $httpCode,
            'body' => is_array($decoded) ? $decoded : substr((string) $response, 0, 500),
        ];
    }

    return ['ok' => true, 'status' => $httpCode, 'body' => $decoded];
}

/**
 * @return array{ok: bool, skipped?: bool, error?: string}
 */
function sendMailIfConfigured(string $subject, string $body): array
{
    $config = loadEuConfig();
    $to = trim((string) ($config['MAIL_TO'] ?? ''));
    if ($to === '') {
        return ['ok' => false, 'skipped' => true, 'error' => 'MAIL_TO is not configured'];
    }

    $from = trim((string) ($config['MAIL_FROM'] ?? 'noreply@meowmatrix.eu'));
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $from,
        'Reply-To: ' . $from,
        'X-Mailer: meowmatrix-eu-forms',
    ];

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $sent = @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    if (!$sent) {
        return ['ok' => false, 'error' => 'mail() failed'];
    }

    return ['ok' => true];
}

function tooManySubmissions(string $bucket, int $maxAttempts = 8, int $windowSeconds = 600): bool
{
    $ip = clientIp() ?: 'unknown';
    $dir = logsDirectory();
    if (!is_dir($dir) || !is_writable($dir)) {
        return false;
    }

    $file = $dir . DIRECTORY_SEPARATOR . 'rate-' . preg_replace('/[^a-z0-9_-]/i', '', $bucket) . '.json';
    $now = time();
    $data = [];
    if (is_file($file)) {
        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }

    $hits = [];
    foreach (($data[$ip] ?? []) as $ts) {
        if (is_int($ts) && $ts > $now - $windowSeconds) {
            $hits[] = $ts;
        }
    }

    if (count($hits) >= $maxAttempts) {
        $data[$ip] = $hits;
        @file_put_contents($file, json_encode($data), LOCK_EX);

        return true;
    }

    $hits[] = $now;
    $data[$ip] = $hits;

    foreach ($data as $key => $list) {
        $fresh = [];
        foreach ((array) $list as $ts) {
            if (is_int($ts) && $ts > $now - $windowSeconds) {
                $fresh[] = $ts;
            }
        }
        if ($fresh === []) {
            unset($data[$key]);
        } else {
            $data[$key] = $fresh;
        }
    }

    @file_put_contents($file, json_encode($data), LOCK_EX);

    return false;
}

/**
 * Shared POST intake: JSON body or form POST.
 *
 * @return array<string, mixed>
 */
function readFormPayload(): array
{
    $data = readJsonBody();
    if ($data === [] && !empty($_POST) && is_array($_POST)) {
        $data = $_POST;
    }

    return $data;
}

function rejectUnlessPost(): void
{
    $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? ''));
    if ($method === 'OPTIONS') {
        jsonResponse(204, ['ok' => true]);
    }
    if ($method !== 'POST') {
        jsonResponse(405, ['ok' => false, 'error' => 'Method not allowed']);
    }
}
