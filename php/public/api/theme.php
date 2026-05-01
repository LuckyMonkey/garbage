<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';

use function Demo\request_payload;
use function Demo\json_response;
use function Demo\redirect_to_home;
use function Demo\wants_json;
use function Demo\cookie_secure;

$payload = request_payload();
$theme = strtolower((string) ($payload['theme'] ?? $_GET['theme'] ?? 'dark'));
if (!in_array($theme, ['dark', 'light'], true)) {
    $theme = 'dark';
}

setcookie('demo_theme', $theme, [
    'expires' => time() + 60 * 60 * 24 * 365,
    'path' => '/',
    'secure' => cookie_secure(),
    'httponly' => false,
    'samesite' => 'Lax',
]);

if (wants_json()) {
    json_response(['ok' => true, 'theme' => $theme]);
}

redirect_to_home();
