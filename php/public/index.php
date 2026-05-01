<?php
declare(strict_types=1);

use Demo\Database;
use Demo\Repository;
use function Demo\app_url;
use function Demo\auth_cookie_name;
use function Demo\checkout_markup;
use function Demo\calendar_markup;
use function Demo\consume_flash;
use function Demo\current_theme;
use function Demo\start_app_session;
use function Demo\e;
use function Demo\env;
use function Demo\file_hasher_markup;
use function Demo\file_sorter_markup;
use function Demo\image_editor_markup;
use function Demo\feedback_markup;
use function Demo\gis_markup;
use function Demo\inventory_markup;
use function Demo\live_markup;
use function Demo\login_markup;
use function Demo\plain_mode;
use function Demo\recipe_markup;
use function Demo\verify_auth_cookie;
use function Demo\theme_toggle_markup;

start_app_session();

spl_autoload_register(static function (string $class): void {
    $prefix = 'Demo\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/../src/Support.php';
require_once __DIR__ . '/../src/render.php';

$plain = plain_mode();
$theme = current_theme();
$repo = new Repository((new Database())->pdo());
$sheets = $repo->sheets();
$meta = $repo->metaPayload();
$featureCards = $repo->featureCards();
$events = $repo->latestEvents();
$inventoryItems = $repo->inventoryItems();
$geoSites = $repo->geoSites();
$fileBatch = $repo->fileBatch();
$user = $_SESSION['demo_user'] ?? null;
if ($user === null) {
    $cookieUserId = isset($_COOKIE[auth_cookie_name()]) ? verify_auth_cookie((string) $_COOKIE[auth_cookie_name()]) : null;
    if ($cookieUserId !== null) {
        $cookieUser = $repo->userById($cookieUserId);
        if ($cookieUser !== null) {
            $user = $cookieUser;
            $_SESSION['demo_user'] = $cookieUser;
        }
    }
}
$month = date('Y-m');
$snapshot = [
    'app' => env('APP_NAME', 'PHP React Islands Demo'),
    'theme' => $theme,
    'plain_mode' => $plain,
    'sheet_count' => count($sheets),
    'table_counts' => $repo->counts(),
    'user' => $user,
    'generated_at' => gmdate(DATE_ATOM),
];

$checkout = [
    'customer_name' => $user['display_name'] ?? 'Demo Buyer',
    'email' => $user['email'] ?? 'buyer@example.com',
    'coupon' => 'SAVE10',
    'shipping_method' => 'express',
    'shipping_methods' => [
        ['id' => 'standard', 'label' => 'Standard', 'price_cents' => 700],
        ['id' => 'express', 'label' => 'Express', 'price_cents' => 1800],
        ['id' => 'pickup', 'label' => 'Pickup', 'price_cents' => 0],
    ],
    'items' => [
        ['name' => 'Adaptive UI kit', 'description' => 'Primary interface bundle for the stack.', 'quantity' => 1, 'price_cents' => 6400],
        ['name' => 'Hydration island pack', 'description' => 'React components that mount over server HTML.', 'quantity' => 2, 'price_cents' => 2800],
        ['name' => 'Ops support', 'description' => 'Proxy, DB, and deployment configuration.', 'quantity' => 1, 'price_cents' => 2200],
    ],
];
$checkout['subtotal_cents'] = array_reduce($checkout['items'], static function (int $sum, array $item): int {
    return $sum + ((int) $item['price_cents'] * max(1, (int) $item['quantity']));
}, 0);
$checkout['shipping_cents'] = 1800;
$checkout['tax_cents'] = (int) round($checkout['subtotal_cents'] * 0.0875);
$checkout['discount_cents'] = 1000;
$checkout['total_cents'] = max(0, $checkout['subtotal_cents'] + $checkout['shipping_cents'] + $checkout['tax_cents'] - $checkout['discount_cents']);
$checkout['order_ref'] = 'PREVIEW-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

$imageEditor = [
    'title' => 'Manipulated PHP image',
    'variant' => 'gradient',
    'accent' => '22c55e',
    'overlay' => '0f172a',
    'src' => '/image.php?variant=gradient&title=' . urlencode('Manipulated PHP image') . '&accent=22c55e&overlay=0f172a',
];

$fileSorter = [
    'groups' => $fileBatch ? (json_decode((string) $fileBatch['payload'], true, 512, JSON_THROW_ON_ERROR)['groups'] ?? []) : [
        'docs' => ['pdf', 'txt'],
        'images' => ['png', 'jpg', 'svg'],
        'archive' => ['zip', 'gz'],
    ],
    'files' => $fileBatch ? (json_decode((string) $fileBatch['payload'], true, 512, JSON_THROW_ON_ERROR)['files'] ?? []) : [
        ['name' => 'brand-guide.pdf', 'size' => 842110],
        ['name' => 'logo.svg', 'size' => 4412],
        ['name' => 'hero-banner.png', 'size' => 211430],
    ],
];

$selectedInventory = $inventoryItems[0] ?? [];
$inventory = [
    'items' => $inventoryItems,
    'selected' => $selectedInventory,
    'barcode_src' => '/image.php?variant=barcode&title=' . urlencode((string) ($selectedInventory['barcode_value'] ?? 'SKU')) . '&accent=0f766e',
    'qr_src' => '/image.php?variant=qr&title=' . urlencode((string) ($selectedInventory['qr_value'] ?? 'QR')) . '&accent=0f766e',
];

$recipe = [
    'name' => 'Sheet-pan braised vegetables',
    'servings' => 4,
    'target_servings' => 6,
    'ingredients' => [
        ['name' => 'Carrots', 'amount' => 3, 'unit' => 'cups'],
        ['name' => 'Olive oil', 'amount' => 3, 'unit' => 'tbsp'],
        ['name' => 'Garlic', 'amount' => 4, 'unit' => 'cloves'],
        ['name' => 'Cumin', 'amount' => 1.5, 'unit' => 'tsp'],
        ['name' => 'Lemon', 'amount' => 1, 'unit' => 'whole'],
    ],
];

$fileHasher = [
    'name' => 'upload.bin',
];

$heroPayload = [];
if (isset($sheets[0]['payload'])) {
    $decoded = json_decode((string) $sheets[0]['payload'], true, 512, JSON_THROW_ON_ERROR);
    if (is_array($decoded)) {
        $heroPayload = $decoded;
    }
}

if (isset($meta['description'])) {
    $description = (string) $meta['description'];
} else {
    $description = 'PHP and React islands demo stack';
}

$pageTitle = env('APP_NAME', 'PHP React Islands Demo');
$bodyClass = $theme === 'dark' ? 'theme-dark' : 'theme-light';
$flash = consume_flash();

?><!doctype html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="<?= e($theme === 'dark' ? '#0f172a' : '#f8fafc') ?>">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <link rel="stylesheet" href="/vendor/fontawesome-mini.css">
  <link rel="stylesheet" href="/site.css">
  <?php if (!$plain): ?>
    <script defer src="/assets/app.js" type="module"></script>
  <?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="page-shell">
    <?php if (is_array($flash)): ?>
      <div class="flash flash--<?= e((string) ($flash['type'] ?? 'info')) ?>" role="status">
        <strong><?= e(ucfirst((string) ($flash['type'] ?? 'info'))) ?></strong>
        <span><?= e((string) ($flash['message'] ?? '')) ?></span>
      </div>
    <?php endif; ?>
    <header class="topbar">
      <div>
        <p class="eyebrow">Docker stack</p>
        <h1><?= e($pageTitle) ?></h1>
        <p class="lede">Static HTML first. React islands hydrate only where needed.</p>
      </div>
      <div class="topbar__actions">
        <?= theme_toggle_markup($theme, $plain) ?>
        <a class="button button--ghost" href="<?= e(app_url()) ?>/?view=plain">Plain mode</a>
      </div>
    </header>

    <main id="main" class="layout">
      <section class="hero card">
        <div class="hero__copy">
          <p class="eyebrow"><?= e((string) ($sheets[0]['sheet_type'] ?? 'page')) ?></p>
          <h2><?= e((string) ($sheets[0]['title'] ?? 'PHP React Islands Demo')) ?></h2>
          <p><?= e((string) ($sheets[0]['summary'] ?? '')) ?></p>
          <div class="hero__actions">
            <a class="button" href="#islands">Jump to islands</a>
            <a class="button button--ghost" href="#docs">Read docs</a>
          </div>
        </div>
        <aside class="hero__panel">
          <h3>Sheet-backed highlights</h3>
          <ul class="check-list">
            <?php foreach ((array) ($heroPayload['highlights'] ?? []) as $item): ?>
              <li><?= e((string) $item) ?></li>
            <?php endforeach; ?>
          </ul>
        </aside>
      </section>

      <section class="grid grid--cards" aria-label="Feature cards">
        <?php foreach ($featureCards as $card): ?>
          <article class="card">
            <p class="eyebrow">Example</p>
            <h3><?= e((string) ($card['title'] ?? 'Example')) ?></h3>
            <p><?= e((string) ($card['body'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </section>

      <section class="grid grid--two">
        <article class="card">
          <p class="eyebrow">Meta</p>
          <h2>Database-driven meta component</h2>
          <p><?= e((string) ($meta['description'] ?? '')) ?></p>
          <ul class="meta-list">
            <li><strong>Title</strong> <span><?= e($pageTitle) ?></span></li>
            <li><strong>Theme</strong> <span><?= e($theme) ?></span></li>
            <li><strong>Plain mode</strong> <span><?= $plain ? 'on' : 'off' ?></span></li>
          </ul>
        </article>
        <article class="card">
          <p class="eyebrow">Sheets</p>
          <h2>Multiple rows, multiple roles</h2>
          <div class="sheet-table" role="table" aria-label="Sheet rows">
            <?php foreach ($sheets as $sheet): ?>
              <div class="sheet-row" role="row">
                <div role="cell">
                  <strong><?= e((string) $sheet['title']) ?></strong>
                  <p><?= e((string) $sheet['summary']) ?></p>
                </div>
                <div role="cell"><?= e((string) $sheet['sheet_type']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </article>
      </section>

      <section class="card">
        <p class="eyebrow">PHP image demos</p>
        <h2>Server-generated SVG previews</h2>
        <div class="image-grid">
          <figure>
            <img src="/image.php?variant=gradient&title=Server%20Gradient&accent=22c55e" alt="Green gradient server image demo" />
            <figcaption>Gradient banner</figcaption>
          </figure>
          <figure>
            <img src="/image.php?variant=portrait&title=Demo%20Profile&accent=f97316" alt="Portrait style server image demo" />
            <figcaption>Profile card</figcaption>
          </figure>
          <figure>
            <img src="/image.php?variant=chart&title=Live%20Metrics&accent=0f766e" alt="Chart style server image demo" />
            <figcaption>Chart card</figcaption>
          </figure>
        </div>
      </section>

      <section class="grid grid--two">
        <?= checkout_markup($checkout) ?>
        <?= image_editor_markup($imageEditor) ?>
      </section>

      <section class="grid grid--two">
        <?= file_sorter_markup($fileSorter) ?>
        <?= inventory_markup($inventory) ?>
      </section>

      <section class="grid grid--two">
        <?= recipe_markup($recipe) ?>
        <?= file_hasher_markup($fileHasher) ?>
      </section>

      <section class="grid grid--two">
        <?= gis_markup(['sites' => $geoSites]) ?>
        <section class="card">
          <p class="eyebrow">Dense patterns</p>
          <h2>Inventory and file-workflows are backed by PHP</h2>
          <p>This stack is not limited to forms and calendars. It can also sort files, adjust inventory, and render code-based previews from the server.</p>
          <ul class="check-list">
            <li>Checkout calculations and order persistence</li>
            <li>File classification and batch logging in Postgres</li>
            <li>Inventory counter with barcode and QR previews</li>
            <li>Leaflet GIS markers from Postgres geo rows</li>
            <li>File hashing with persisted audit records</li>
            <li>Recipe scaling and ingredient math on the client</li>
          </ul>
        </section>
      </section>

      <section id="islands" class="grid grid--two">
        <?= login_markup($user) ?>
        <?= feedback_markup() ?>
      </section>

      <section class="grid grid--two">
        <?= calendar_markup($events, $month) ?>
        <?= live_markup($snapshot) ?>
      </section>

      <section class="card">
        <p class="eyebrow">Accessibility</p>
        <h2>Bot, Lynx, and no-JS mode</h2>
        <p>The page stays readable because the PHP template renders the full content before any React bundle loads.</p>
        <div class="docs-grid" id="docs">
          <a class="docs-card" href="./ARCHITECTURE.md">Architecture</a>
          <a class="docs-card" href="./php/README.md">PHP runtime</a>
          <a class="docs-card" href="./react/README.md">React runtime</a>
          <a class="docs-card" href="./db/README.md">Postgres seed</a>
          <a class="docs-card" href="./proxy/README.md">Proxy</a>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
