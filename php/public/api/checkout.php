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

$items = [];
if (is_array($payload['items'] ?? null)) {
    $items = $payload['items'];
} elseif (isset($payload['items_json'])) {
    $decodedItems = json_decode((string) $payload['items_json'], true, 512, JSON_THROW_ON_ERROR);
    if (is_array($decodedItems)) {
        $items = $decodedItems;
    }
}
$customerName = trim((string) ($payload['customer_name'] ?? ''));
$email = trim((string) ($payload['email'] ?? ''));

if ($customerName === '' || $email === '' || $items === []) {
    if (wants_json()) {
        json_response(['ok' => false, 'message' => 'Missing checkout data'], 422);
    }

    redirect_to_home();
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += ((int) ($item['price_cents'] ?? 0)) * max(1, (int) ($item['quantity'] ?? 1));
}

$shipping = (int) ($payload['shipping_cents'] ?? 0);
$tax = (int) round($subtotal * 0.0875);
$discount = (int) ($payload['discount_cents'] ?? 0);
$total = max(0, $subtotal + $shipping + $tax - $discount);

$repo = new Repository((new Database())->pdo());
$order = $repo->storeCheckoutOrder([
    'order_ref' => 'ORD-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)),
    'customer_name' => $customerName,
    'email' => $email,
    'currency' => 'USD',
    'subtotal_cents' => $subtotal,
    'tax_cents' => $tax,
    'shipping_cents' => $shipping,
    'discount_cents' => $discount,
    'total_cents' => $total,
    'items' => $items,
    'shipping_method' => $payload['shipping_method'] ?? 'standard',
]);

if (wants_json()) {
    json_response(['ok' => true, 'order' => $order]);
}

flash('success', sprintf('Checkout stored as %s', $order['order_ref']));
redirect_to_home();
