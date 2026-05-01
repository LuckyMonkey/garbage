<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';

use Demo\Database;
use Demo\Repository;
use function Demo\json_response;
use function Demo\request_payload;
use function Demo\wants_json;

$payload = request_payload();

$id = (int) ($payload['id'] ?? 0);
$delta = (int) ($payload['delta'] ?? 0);

if ($id <= 0 || $delta === 0) {
    json_response(['ok' => false, 'message' => 'Missing item id or delta'], 422);
}

$repo = new Repository((new Database())->pdo());
$item = $repo->updateInventoryStock($id, $delta);

if ($item === null) {
    json_response(['ok' => false, 'message' => 'Item not found'], 404);
}

json_response(['ok' => true, 'item' => $item]);
