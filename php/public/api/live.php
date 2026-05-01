<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';
require_once __DIR__ . '/../../src/Config.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Repository.php';

use Demo\Database;
use Demo\Repository;
use function Demo\current_theme;
use function Demo\json_response;

usleep(150000);

$repo = new Repository((new Database())->pdo());

json_response([
    'ok' => true,
    'generated_at' => gmdate(DATE_ATOM),
    'theme' => current_theme(),
    'table_counts' => $repo->counts(),
    'message' => 'Fetched over a promise and read via React use().',
]);

