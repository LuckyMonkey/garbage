# Architecture

This stack is intentionally split into separate runtimes:

1. `db` runs Postgres 16.
2. `php` runs PHP-FPM and renders the HTML document, API endpoints, and image demos.
3. `react` runs an Nginx static server that serves the built React 19 bundle.
4. `canary` runs Caddy and is the only exposed HTTP entrypoint.

## Request Flow

1. The browser requests `http://demo.localhost`.
2. `canary` receives the request.
3. `canary` sends normal page requests to `php` over the Docker network.
4. `canary` sends `/assets/*` requests to `react` over the Docker network.
5. `php` connects to `db` with the service name `db`.

Concrete example:

```php
$payload = request_payload();
$user = $repo->authUser($payload['email'], $payload['password']);
setcookie(auth_cookie_name(), issue_auth_cookie($user), [...]);
```

That is the real login exchange. The page reloads with the session and auth cookie intact.

## Why this split exists

- PHP owns the HTML shell and the bot/plain fallback.
- React only hydrates islands.
- Postgres is isolated from the web layer.
- The proxy keeps browser-facing URLs clean and stable.

## Local Operations

The repository includes a `Makefile` so the common path is one command:

```bash
make up
make health
make logs
make down
```

The health check exercises the public proxy, not individual containers.

## Plain Mode

If the browser is a bot, Lynx, or `?view=plain` is set, PHP skips the React script tag.
That makes the page usable without JavaScript.

The plain path still supports:

- login
- logout
- checkout submission
- feedback submission
- file sorting
- file hashing

React only adds richer controls when JS is available.

## Demo Data Model

The Postgres seed creates:

- `demo_sheets` for content sheets
- `demo_users` for auth login
- `demo_calendar_events` for the calendar widget
- `demo_feedback` for form submissions

Additional tables support the denser demos:

- `demo_checkout_orders`
- `demo_file_batches`
- `demo_file_hashes`
- `demo_inventory_items`
- `demo_geo_sites`

The sheets table is the main content store. It holds rows for:

- the page shell
- style tokens
- meta data
- island configuration
- feature examples

## AWS Shape

The same split works on AWS without changing the application model.

Recommended deployment mapping:

- `canary` behind an Application Load Balancer
- `php` in ECS/Fargate or on EC2
- `react` in ECS/Fargate or as a static runtime image
- `db` in RDS Postgres, or in a private container with persistent storage for demos

The important rule is that the browser only sees the proxy, and the proxy only talks to the internal services over the private network.

For more on the request order, see [DATA-FLOW.md](./DATA-FLOW.md).
