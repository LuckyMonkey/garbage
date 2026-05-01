<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';
require_once __DIR__ . '/../../src/Mcp.php';

use Demo\Database;
use Demo\Repository;
use function Demo\hash_file_payload;
use function Demo\flash;
use function Demo\json_response;
use function Demo\redirect_to_home;
use function Demo\request_payload;
use function Demo\wants_json;
use function Demo\start_app_session;

start_app_session();

$payload = request_payload();

if (isset($_FILES['file']) && is_array($_FILES['file']) && ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
    $name = (string) ($_FILES['file']['name'] ?? 'upload.bin');
    $mime = (string) ($_FILES['file']['type'] ?? 'application/octet-stream');
    $content = file_get_contents((string) $_FILES['file']['tmp_name']);
    if ($content === false) {
        json_response(['ok' => false, 'message' => 'Unable to read uploaded file'], 400);
    }
    $payload = hash_file_payload($name, $mime, $content);
} else {
    $name = trim((string) ($payload['name'] ?? 'text.txt'));
    $content = isset($payload['content_b64']) ? (string) $payload['content_b64'] : (string) ($payload['content'] ?? '');
    $mime = trim((string) ($payload['mime_type'] ?? 'text/plain'));
    if ($content === '') {
        json_response(['ok' => false, 'message' => 'No file content provided'], 422);
    }
    if (isset($payload['content_b64'])) {
        $decoded = base64_decode($content, true);
        if ($decoded === false) {
            json_response(['ok' => false, 'message' => 'Invalid file payload'], 422);
        }
        $content = $decoded;
    }
    $payload = hash_file_payload($name, $mime, $content);
}

$repo = new Repository((new Database())->pdo());
$stored = $repo->storeFileHash($payload);

if (wants_json()) {
    json_response(['ok' => true, 'hash' => $stored]);
}

flash('success', sprintf('Hash stored for %s', $stored['original_name']));
redirect_to_home();
