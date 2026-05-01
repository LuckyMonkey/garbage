# Data Flow

This file documents what moves where in the app.

## Core Flow

```text
Browser
  -> Caddy "canary" at demo.localhost
    -> PHP-FPM for HTML, forms, API endpoints, SVG images
    -> React/Nginx for /assets/app.js and Leaflet-enhanced UI
    -> Postgres for users, sheets, inventory, orders, files, hashes, GIS sites
```

## Main Page Request

1. The browser requests `/`.
2. `canary` forwards the request to `php/public/index.php`.
3. PHP loads:
   - the session
   - the signed auth cookie
   - the sheet rows from Postgres
   - the inventory, calendar, GIS, and demo data
4. PHP renders HTML first.
5. If the browser is not in plain mode, PHP also includes `/assets/app.js`.
6. React mounts islands by reading `data-island` and `data-props`.

## Auth Flow

```text
Login form -> /api/login.php -> Postgres auth_users -> session + signed cookie -> redirect back to /
```

Login is real:

- the password is verified against the database hash
- a session user is saved
- a signed cookie is issued so the login survives reloads

Logout clears both the session state and the auth cookie.

## Checkout Flow

```text
Checkout island -> /api/checkout.php -> Postgres demo_checkout_orders -> flash banner -> redirect back to /
```

The React checkout island posts JSON.
The plain HTML fallback posts the same fields with a standard form submission.

## File Sort Flow

```text
File sorter island -> /api/filesort.php -> Postgres demo_file_batches -> redirect back to /
```

The island can sort pasted filenames or selected files.
PHP classifies them by extension and stores the batch payload.

## File Hash Flow

```text
File hasher island/form -> /api/file-hash.php -> Postgres demo_file_hashes -> flash banner -> redirect back to /
```

Both paths work:

- React can send base64 payloads for selected files
- the no-JS form can submit raw text or a real upload

## GIS Flow

```text
GIS island -> Postgres demo_geo_sites -> Leaflet map -> browser rendering only
```

The site markers come from the database.
Leaflet only handles presentation and interaction in the browser.

## What React Owns

React owns:

- enhancement and interaction
- local state for checkout, recipes, GIS selection, and file sorting UI
- client-side calculations like recipe scaling
- promise rendering for the `use()` demo

React does not own:

- authentication source of truth
- database writes
- file hashing
- checkout persistence

Those stay in PHP and Postgres.
