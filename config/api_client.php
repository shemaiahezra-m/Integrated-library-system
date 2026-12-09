<?php
declare(strict_types=1);

require_once __DIR__ . '/student.php';

function apiBaseUrl(): string
{
    $configured = getenv('LIBRARY_API_BASE_URL');
    if ($configured) return rtrim($configured, '/');

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $projectPath = dirname(dirname($script));
    $projectPath = str_replace(' ', '%20', $projectPath);
    return 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $projectPath . '/api';
}

/** @return array{status:int,data:array} */
function apiRequest(string $endpoint, string $method = 'GET', ?array $payload = null): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required for REST integration.');
    }

    $sessionId = session_id();
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();

    $handle = curl_init(apiBaseUrl() . '/' . ltrim($endpoint, '/'));
    $headers = ['Accept: application/json'];
    $newSessionId = null;
    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_COOKIE => session_name() . '=' . $sessionId,
        CURLOPT_HEADERFUNCTION => static function ($handle, string $header) use (&$newSessionId): int {
            if (stripos($header, 'Set-Cookie:') === 0 && preg_match('/' . preg_quote(session_name(), '/') . '=([^;]+)/i', $header, $matches)) {
                $newSessionId = $matches[1];
            }
            return strlen($header);
        },
    ]);
    if ($payload !== null) {
        curl_setopt($handle, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $headers[] = 'Content-Type: application/json';
        curl_setopt($handle, CURLOPT_HTTPHEADER, $headers);
    }

    $body = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $error = curl_error($handle);
    curl_close($handle);
    if ($newSessionId) session_id($newSessionId);
    session_start();

    if ($body === false) throw new RuntimeException('Library API request failed: ' . $error);
    $data = json_decode($body, true);
    if (!is_array($data)) throw new RuntimeException('Library API returned invalid JSON.');
    return ['status' => $status, 'data' => $data];
}

function apiData(array $response): array
{
    if (($response['status'] ?? 500) >= 400) {
        throw new RuntimeException((string) ($response['data']['error'] ?? 'Library API request failed.'));
    }
    return $response['data'];
}
