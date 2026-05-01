<?php
declare(strict_types=1);

namespace Demo;

function theme_toggle_markup(string $theme, bool $plainMode): string
{
    $next = $theme === 'dark' ? 'light' : 'dark';
    $label = $theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
    $icon = $theme === 'dark' ? 'moon' : 'sun';

    ob_start();
    ?>
    <form class="theme-toggle" method="post" action="/api/theme.php" data-island="theme-toggle" data-props='<?= e(json_encode(['theme' => $theme], JSON_THROW_ON_ERROR)) ?>'>
      <input type="hidden" name="theme" value="<?= e($next) ?>" />
      <button class="chip-button" type="submit" aria-label="<?= e($label) ?>">
        <span class="chip-button__icon" aria-hidden="true"><i class="fa-solid fa-<?= e($icon) ?>"></i></span>
        <span class="chip-button__label"><?= e($theme === 'dark' ? 'Dark mode' : 'Light mode') ?></span>
      </button>
      <noscript>
        <p class="help-inline">JavaScript is off. Submit this form to change the theme.</p>
      </noscript>
    </form>
    <?php
    return (string) ob_get_clean();
}

function login_markup(?array $user): string
{
    $name = $user['display_name'] ?? null;
    $email = $user['email'] ?? null;

    ob_start();
    ?>
    <section class="card card--interactive" data-island="auth-login" data-props='<?= e(json_encode(['user' => $user], JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Auth demo</p>
        <h2>User login</h2>
        <p class="lede">The form posts to PHP, sets a session, and can be enhanced by React.</p>
      </div>
      <div class="card__body">
        <?php if ($name !== null && $email !== null): ?>
          <div class="status status--success" role="status">
            <strong><?= e($name) ?></strong>
            <span><?= e($email) ?></span>
          </div>
          <form method="post" action="/api/logout.php">
            <button class="button button--ghost" type="submit">Log out</button>
          </form>
        <?php else: ?>
          <form class="stack" method="post" action="/api/login.php">
            <label class="field">
              <span>Email</span>
              <input type="email" name="email" value="demo@example.com" autocomplete="email" required />
            </label>
            <label class="field">
              <span>Password</span>
              <input type="password" name="password" value="demo123" autocomplete="current-password" required />
            </label>
            <button class="button" type="submit">Sign in</button>
            <p class="help-inline">Demo credentials: demo@example.com / demo123</p>
          </form>
        <?php endif; ?>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function feedback_markup(): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="feedback-form" data-props='{}'>
      <div class="card__header">
        <p class="eyebrow">Forms</p>
        <h2>Feedback capture</h2>
        <p class="lede">A simple responsive form that stores submissions in Postgres.</p>
      </div>
      <div class="card__body">
        <form class="stack" method="post" action="/api/feedback.php">
          <div class="grid-2">
            <label class="field">
              <span>Name</span>
              <input type="text" name="name" autocomplete="name" required />
            </label>
            <label class="field">
              <span>Email</span>
              <input type="email" name="email" autocomplete="email" required />
            </label>
          </div>
          <label class="field">
            <span>Topic</span>
            <select name="topic" required>
              <option value="general">General</option>
              <option value="bug">Bug report</option>
              <option value="feature">Feature request</option>
            </select>
          </label>
          <label class="field">
            <span>Message</span>
            <textarea name="message" rows="4" required></textarea>
          </label>
          <button class="button" type="submit">Submit feedback</button>
        </form>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function calendar_markup(array $events, string $month): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="calendar-widget" data-props='<?= e(json_encode(['events' => $events, 'month' => $month], JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Calendar</p>
        <h2>Responsive event grid</h2>
        <p class="lede">The calendar uses semantic table markup, so it remains usable without JavaScript.</p>
      </div>
      <div class="card__body">
        <div class="calendar">
          <div class="calendar__toolbar">
            <button class="button button--ghost" type="button" data-calendar-nav="prev">Prev</button>
            <strong><?= e(date('F Y', strtotime($month . '-01'))) ?></strong>
            <button class="button button--ghost" type="button" data-calendar-nav="next">Next</button>
          </div>
          <table class="calendar__table">
            <thead>
              <tr>
                <th scope="col">Sun</th>
                <th scope="col">Mon</th>
                <th scope="col">Tue</th>
                <th scope="col">Wed</th>
                <th scope="col">Thu</th>
                <th scope="col">Fri</th>
                <th scope="col">Sat</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="calendar__day calendar__day--muted">1</span></td>
                <td><span class="calendar__day">2</span><span class="calendar__event">Hydration demo</span></td>
                <td><span class="calendar__day">3</span><span class="calendar__event">Auth login</span></td>
                <td><span class="calendar__day">4</span></td>
                <td><span class="calendar__day">5</span><span class="calendar__event">Forms</span></td>
                <td><span class="calendar__day">6</span></td>
                <td><span class="calendar__day">7</span></td>
              </tr>
            </tbody>
          </table>
          <div class="calendar__list">
            <?php foreach ($events as $event): ?>
              <article class="calendar-item" style="--event-color: <?= e((string) $event['color']) ?>;">
                <strong><?= e((string) $event['title']) ?></strong>
                <span><?= e((string) date('M j, g:ia', strtotime((string) $event['starts_at']))) ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function live_markup(array $snapshot): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="use-demo" data-props='<?= e(json_encode(['snapshot' => $snapshot], JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">React use()</p>
        <h2>Live data promise</h2>
        <p class="lede">This island demonstrates a promise-driven read with <code>use()</code>.</p>
      </div>
      <div class="card__body">
        <pre class="code-block"><?= e(json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) ?></pre>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function checkout_markup(array $checkout): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="checkout-demo" data-props='<?= e(json_encode($checkout, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Checkout</p>
        <h2>Cart, taxes, shipping, and promo codes</h2>
        <p class="lede">This demo behaves like a real checkout, but it remains lightweight and fast.</p>
      </div>
      <div class="card__body">
        <div class="checkout">
          <?php foreach ($checkout['items'] as $item): ?>
            <article class="checkout-item">
              <div>
                <strong><?= e((string) $item['name']) ?></strong>
                <p><?= e((string) $item['description']) ?></p>
              </div>
              <div class="checkout-item__meta">
                <span>x<?= e((string) $item['quantity']) ?></span>
                <strong>$<?= e(number_format(((int) $item['price_cents']) / 100, 2)) ?></strong>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="checkout-summary">
          <div><span>Subtotal</span><strong>$<?= e(number_format(((int) $checkout['subtotal_cents']) / 100, 2)) ?></strong></div>
          <div><span>Tax</span><strong>$<?= e(number_format(((int) $checkout['tax_cents']) / 100, 2)) ?></strong></div>
          <div><span>Shipping</span><strong>$<?= e(number_format(((int) $checkout['shipping_cents']) / 100, 2)) ?></strong></div>
          <div><span>Discount</span><strong>-$<?= e(number_format(((int) $checkout['discount_cents']) / 100, 2)) ?></strong></div>
          <div class="checkout-summary__total"><span>Total</span><strong>$<?= e(number_format(((int) $checkout['total_cents']) / 100, 2)) ?></strong></div>
        </div>
        <form class="stack" method="post" action="/api/checkout.php">
          <input type="hidden" name="items_json" value="<?= e(json_encode($checkout['items'], JSON_THROW_ON_ERROR)) ?>" />
          <input type="hidden" name="shipping_cents" value="<?= e((string) $checkout['shipping_cents']) ?>" />
          <input type="hidden" name="discount_cents" value="<?= e((string) $checkout['discount_cents']) ?>" />
          <div class="grid-2">
            <label class="field">
              <span>Name</span>
              <input type="text" name="customer_name" value="<?= e((string) $checkout['customer_name']) ?>" required />
            </label>
            <label class="field">
              <span>Email</span>
              <input type="email" name="email" value="<?= e((string) $checkout['email']) ?>" required />
            </label>
          </div>
          <label class="field">
            <span>Coupon</span>
            <input type="text" name="coupon" value="<?= e((string) $checkout['coupon']) ?>" placeholder="SAVE10" />
          </label>
          <label class="field">
            <span>Shipping</span>
            <select name="shipping_method">
              <?php foreach ($checkout['shipping_methods'] as $method): ?>
                <option value="<?= e((string) $method['id']) ?>"<?= ($method['id'] === $checkout['shipping_method']) ? ' selected' : '' ?>>
                  <?= e((string) $method['label']) ?> - $<?= e(number_format(((int) $method['price_cents']) / 100, 2)) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="button" type="submit">Place order</button>
        </form>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function image_editor_markup(array $imageEditor): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="image-editor" data-props='<?= e(json_encode($imageEditor, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Image manipulator</p>
        <h2>PHP-rendered image controls</h2>
        <p class="lede">Tune the preview, then regenerate the image from the PHP endpoint.</p>
      </div>
      <div class="card__body">
        <div class="image-editor__preview">
          <img src="<?= e($imageEditor['src']) ?>" alt="Editable PHP generated image preview" />
        </div>
        <div class="grid-2">
          <label class="field">
            <span>Title</span>
            <input type="text" name="title" value="<?= e((string) $imageEditor['title']) ?>" />
          </label>
          <label class="field">
            <span>Variant</span>
            <select name="variant">
              <?php foreach (['gradient' => 'Gradient', 'portrait' => 'Portrait', 'chart' => 'Chart', 'barcode' => 'Barcode', 'qr' => 'QR style'] as $value => $label): ?>
                <option value="<?= e($value) ?>"<?= $value === ($imageEditor['variant'] ?? 'gradient') ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
        <div class="grid-2">
          <label class="field">
            <span>Accent</span>
            <input type="text" name="accent" value="<?= e((string) $imageEditor['accent']) ?>" />
          </label>
          <label class="field">
            <span>Overlay</span>
            <input type="text" name="overlay" value="<?= e((string) $imageEditor['overlay']) ?>" />
          </label>
        </div>
        <p class="help-inline">The React layer updates the image URL; PHP generates the SVG response.</p>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function file_sorter_markup(array $fileSorter): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="file-sorter" data-props='<?= e(json_encode($fileSorter, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">File sorter</p>
        <h2>React input, PHP classifier</h2>
        <p class="lede">Drop filenames or pick files. PHP sorts them into categories and returns a sort plan.</p>
      </div>
      <div class="card__body">
        <form class="stack" method="post" action="/api/filesort.php" enctype="multipart/form-data">
          <p class="file-drop__hint">Drag files here or use the picker.</p>
          <label class="field">
            <span>Paste filenames</span>
            <textarea name="file_names" rows="5" placeholder="one-file.php&#10;logo.svg&#10;report.pdf"></textarea>
          </label>
          <label class="field">
            <span>Upload files</span>
            <input type="file" name="files[]" multiple />
          </label>
          <button class="button" type="submit">Sort files</button>
        </form>
        <div class="file-sorter__columns">
          <?php foreach ($fileSorter['groups'] as $group => $extensions): ?>
            <article class="file-group">
              <strong><?= e(ucfirst((string) $group)) ?></strong>
              <p><?= e(implode(', ', array_map(static fn ($ext) => '.' . $ext, $extensions))) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function inventory_markup(array $inventory): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="inventory-counter" data-props='<?= e(json_encode($inventory, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Inventory</p>
        <h2>Counter, barcode, and QR preview</h2>
        <p class="lede">This island reads live stock rows from Postgres and previews generated codes from PHP.</p>
      </div>
      <div class="card__body">
        <div class="inventory-grid">
          <?php foreach ($inventory['items'] as $item): ?>
            <button class="inventory-card" type="button" data-sku="<?= e((string) $item['sku']) ?>">
              <strong><?= e((string) $item['name']) ?></strong>
              <span><?= e((string) $item['sku']) ?></span>
              <em>Stock <?= e((string) $item['stock']) ?> <?= e((string) $item['unit']) ?></em>
            </button>
          <?php endforeach; ?>
        </div>
        <div class="inventory-panel">
          <div class="inventory-panel__codes">
            <img src="<?= e($inventory['barcode_src']) ?>" alt="Barcode preview" />
            <img src="<?= e($inventory['qr_src']) ?>" alt="QR preview" />
          </div>
          <div class="inventory-panel__summary">
            <strong><?= e((string) ($inventory['selected']['name'] ?? 'Select an item')) ?></strong>
            <p><?= e((string) ($inventory['selected']['category'] ?? '')) ?></p>
          </div>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function recipe_markup(array $recipe): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="recipe-scaler" data-props='<?= e(json_encode($recipe, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">Recipe scaler</p>
        <h2>Adjust ingredient quantities instantly</h2>
        <p class="lede">The math runs in the client, but the data model and labels are server-rendered.</p>
      </div>
      <div class="card__body">
        <div class="recipe-meta">
          <strong><?= e((string) $recipe['name']) ?></strong>
          <span>Base servings: <?= e((string) $recipe['servings']) ?></span>
        </div>
        <div class="recipe-list">
          <?php foreach ($recipe['ingredients'] as $ingredient): ?>
            <article class="recipe-item">
              <strong><?= e((string) $ingredient['name']) ?></strong>
              <span><?= e((string) $ingredient['amount']) ?> <?= e((string) $ingredient['unit']) ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function file_hasher_markup(array $hasher): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="file-hasher" data-props='<?= e(json_encode($hasher, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">File hasher</p>
        <h2>SHA-256 and MD5 with Postgres audit rows</h2>
        <p class="lede">This form works without JavaScript and still stores a real hash record in the database.</p>
      </div>
      <div class="card__body">
        <form class="stack" method="post" action="/api/file-hash.php" enctype="multipart/form-data">
          <label class="field">
            <span>Pick a file</span>
            <input type="file" name="file" />
          </label>
          <label class="field">
            <span>Or paste text</span>
            <textarea name="content" rows="4" placeholder="Hash this text if no file is selected."></textarea>
          </label>
          <button class="button" type="submit">Hash and store</button>
        </form>
        <p class="help-inline">React enhances the picker and shows the resulting hash live; PHP is the source of truth.</p>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function gis_markup(array $gis): string
{
    ob_start();
    ?>
    <section class="card card--interactive" data-island="gis-demo" data-props='<?= e(json_encode($gis, JSON_THROW_ON_ERROR)) ?>'>
      <div class="card__header">
        <p class="eyebrow">GIS</p>
        <h2>Leaflet map and site registry</h2>
        <p class="lede">Sites come from Postgres. The browser gets Leaflet, and the map stays self-contained.</p>
      </div>
      <div class="card__body">
        <div class="gis-map" aria-label="Static GIS fallback map">
          <p class="gis-map__fallback">Interactive map loads in the browser. The data below is already live from Postgres.</p>
        </div>
        <div class="gis-sidebar">
          <strong>Sites</strong>
          <ul class="gis-list">
            <?php foreach ($gis['sites'] as $site): ?>
              <li>
                <strong><?= e((string) $site['name']) ?></strong>
                <span><?= e((string) $site['kind']) ?> · <?= e((string) $site['lat']) ?>, <?= e((string) $site['lng']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
