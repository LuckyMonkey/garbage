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

$files = [];
if (is_array($payload['files'] ?? null)) {
    $files = $payload['files'];
} elseif (isset($payload['file_names'])) {
    $names = preg_split('/\r?\n/', (string) $payload['file_names']) ?: [];
    $files = array_map(static fn (string $name): array => ['name' => trim($name)], $names);
}

if ($files === [] && isset($_FILES['files']) && is_array($_FILES['files'])) {
    $names = $_FILES['files']['name'] ?? [];
    if (is_array($names)) {
        foreach ($names as $name) {
            if (is_string($name) && $name !== '') {
                $files[] = ['name' => $name];
            }
        }
    }
}

if ($files === []) {
    if (wants_json()) {
        json_response(['ok' => false, 'message' => 'No file list received'], 422);
    }

    redirect_to_home();
}

$groups = [
    'code' => ['php', 'ts', 'tsx', 'js', 'jsx', 'css', 'html', 'json', 'md'],
    'images' => ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'],
    'docs' => ['pdf', 'doc', 'docx', 'txt', 'rtf'],
    'data' => ['csv', 'ods', 'xls', 'xlsx'],
    'archive' => ['zip', 'tar', 'gz', '7z'],
];

$sorted = [];
foreach ($files as $file) {
    $name = trim((string) ($file['name'] ?? $file));
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $category = 'other';
    foreach ($groups as $label => $extensions) {
        if (in_array($ext, $extensions, true)) {
            $category = $label;
            break;
        }
    }
    $sorted[$category][] = $name;
}

$repo = new Repository((new Database())->pdo());
$batch = $repo->storeFileBatch('User file sort batch', [
    'files' => $files,
    'sorted' => $sorted,
]);

if (wants_json()) {
    json_response(['ok' => true, 'batch' => $batch, 'sorted' => $sorted, 'groups' => $groups]);
}

flash('success', sprintf('File batch %s stored', $batch['batch_ref']));
redirect_to_home();
