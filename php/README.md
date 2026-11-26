# PHP Runtime

This container runs PHP-FPM only.

Responsibilities:

- render the HTML document
- render the plain/bot fallback
- provide the API endpoints
- generate the SVG image demos
- talk to Postgres

It does not serve browser traffic directly. `canary` sits in front of it.

The image also includes `nano` with syntax highlighting enabled, so shell-based edits inside the container are readable.

## Path Map

```text
/srv/php-public/index.php  -> main HTML shell
/srv/php-public/api/*.php  -> JSON or redirecting form endpoints
/srv/php-public/image.php   -> SVG image demos
/srv/php-public/src/*.php   -> shared request, auth, DB, and render helpers
```

## How PHP Owns the Data

PHP is the source of truth for:

- auth sessions and the signed auth cookie
- Postgres reads and writes
- checkout order persistence
- file sorting batches
- file hashes
- SVG image generation
- GIS site reads for the Leaflet island

Example request handling:

```php
$payload = request_payload();
$user = $repo->authUser($payload['email'], $payload['password']);

if ($user !== null) {
    $_SESSION['demo_user'] = $user;
    setcookie(auth_cookie_name(), issue_auth_cookie($user), [...]);
}
```

That pattern is repeated for checkout, feedback, file sorting, and file hashing.

## Environment

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`
- `SESSION_NAME`
- `APP_URL`

## Entry points

- `/index.php` for the main page
- `/image.php` for PHP-generated images
- `/api/*.php` for login, theme, feedback, and live data

## No-JS Fallback

If the browser does not load React:

- the HTML still renders
- the forms still submit to PHP
- the auth cookie and session still work
- the SVG image endpoint still works
- the page remains readable in Lynx

The only thing missing is client-side enhancement.

## Visual Layer

The server-rendered page uses a glassy card layout, stronger focus states, and code blocks that are readable in both dark and light themes. Those styles live in [`php/public/site.css`](./public/site.css).
