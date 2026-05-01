<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Support.php';

use function Demo\flash;
use function Demo\clear_auth_cookie;
use function Demo\redirect_to_home;
use function Demo\start_app_session;

start_app_session();

unset($_SESSION['demo_user']);
clear_auth_cookie();
flash('success', 'Signed out');
redirect_to_home();
