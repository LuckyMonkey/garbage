<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';

use Demo\Database;
use Demo\Repository;
use function Demo\flash;
use function Demo\auth_cookie_name;
use function Demo\issue_auth_cookie;
use function Demo\cookie_secure;
use function Demo\env;
use function Demo\json_response;
use function Demo\redirect_to_home;
use function Demo\request_payload;
use function Demo\wants_json;
use function Demo\start_app_session;

start_app_session();

$payload = request_payload();
$email = trim((string) ($payload['email'] ?? ''));
$password = trim((string) ($payload['password'] ?? ''));

$repo = new Repository((new Database())->pdo());
$user = $repo->authUser($email, $password);

if ($user === null) {
    if (wants_json()) {
        json_response(['ok' => false, 'message' => 'Invalid credentials'], 422);
    }

    flash('error', 'Invalid demo credentials');
    redirect_to_home();
}

$_SESSION['demo_user'] = $user;
setcookie(auth_cookie_name(), issue_auth_cookie($user), [
    'expires' => time() + 60 * 60 * 24 * 30,
    'path' => '/',
    'secure' => cookie_secure(),
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (wants_json()) {
    json_response(['ok' => true, 'user' => $user]);
}

redirect_to_home();
