<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';

use Demo\Database;
use Demo\Repository;
use function Demo\json_response;

$repo = new Repository((new Database())->pdo());

json_response([
    'ok' => true,
    'items' => $repo->inventoryItems(),
]);

