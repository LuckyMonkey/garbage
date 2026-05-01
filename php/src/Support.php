<?php
declare(strict_types=1);

namespace Demo;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function env(string $name, string $default = ''): string
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

function plain_mode(): bool
{
    if (isset($_GET['view']) && $_GET['view'] === 'plain') {
        return true;
    }

    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') {
        return true;
    }

    foreach (['lynx', 'w3m', 'curl', 'bot', 'spider', 'slurp', 'crawler', 'wget'] as $needle) {
        if (str_contains($ua, $needle)) {
            return true;
        }
    }

    return false;
}

function wants_json(): bool
{
    $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
    $xhr = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');

    return str_contains($accept, 'application/json') || $xhr === 'xmlhttprequest';
}

function request_payload(): array
{
    $raw = file_get_contents('php://input') ?: '';
    if ($raw !== '' && str_contains(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            return is_array($decoded) ? $decoded : [];
        } catch (\JsonException) {
            return [];
        }
    }

    return $_POST;
}

function current_theme(): string
{
    $theme = $_COOKIE['demo_theme'] ?? 'dark';
    return in_array($theme, ['dark', 'light'], true) ? $theme : 'dark';
}

function app_url(): string
{
    return rtrim(env('APP_URL', 'http://demo.localhost'), '/');
}

function auth_cookie_name(): string
{
    return env('AUTH_COOKIE_NAME', 'demo_auth');
}

function auth_secret(): string
{
    return env('APP_SECRET', 'change-me-for-real-deploys');
}

function cookie_secure(): bool
{
    return str_starts_with(app_url(), 'https://');
}

function start_app_session(): void
{
    session_name(env('SESSION_NAME', 'demo_stack_session'));
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => cookie_secure(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function issue_auth_cookie(array $user): string
{
    $issuedAt = (string) time();
    $payload = (string) ($user['id'] ?? 0) . '|' . $issuedAt;
    $sig = hash_hmac('sha256', $payload, auth_secret());

    return rtrim(strtr(base64_encode($payload . '|' . $sig), '+/', '-_'), '=');
}

function verify_auth_cookie(string $cookie): ?int
{
    $raw = base64_decode(strtr($cookie, '-_', '+/'), true);
    if ($raw === false) {
        return null;
    }

    $parts = explode('|', $raw);
    if (count($parts) !== 3) {
        return null;
    }

    [$userId, $issuedAt, $sig] = $parts;
    if (!ctype_digit($userId) || !ctype_digit($issuedAt)) {
        return null;
    }

    $expected = hash_hmac('sha256', $userId . '|' . $issuedAt, auth_secret());
    if (!hash_equals($expected, $sig)) {
        return null;
    }

    if ((int) $issuedAt < time() - 60 * 60 * 24 * 30) {
        return null;
    }

    return (int) $userId;
}

function clear_auth_cookie(): void
{
    setcookie(auth_cookie_name(), '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => cookie_secure(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function flash(string $type, string $message, array $data = []): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
        'data' => $data,
    ];
}

function consume_flash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function redirect_to_home(): never
{
    header('Location: /', true, 303);
    exit;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function form_value(array $values, string $key, string $default = ''): string
{
    $value = $values[$key] ?? $default;
    return is_string($value) ? $value : $default;
}
