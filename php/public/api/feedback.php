<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';

use Demo\Database;
use Demo\Repository;
use function Demo\flash;
use function Demo\json_response;
use function Demo\redirect_to_home;
use function Demo\request_payload;
use function Demo\wants_json;
use function Demo\start_app_session;

start_app_session();

$payload = request_payload();
$name = trim((string) ($payload['name'] ?? ''));
$email = trim((string) ($payload['email'] ?? ''));
$topic = trim((string) ($payload['topic'] ?? 'general'));
$message = trim((string) ($payload['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    if (wants_json()) {
        json_response(['ok' => false, 'message' => 'Name, email, and message are required'], 422);
    }

    redirect_to_home();
}

$repo = new Repository((new Database())->pdo());
$id = $repo->storeFeedback($name, $email, $topic, $message);

if (wants_json()) {
    json_response(['ok' => true, 'id' => $id]);
}

flash('success', sprintf('Feedback #%d stored', $id));
redirect_to_home();
