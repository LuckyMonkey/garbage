# PHP React Islands Demo Stack

This repository is a Docker-first demo stack with:

- PHP as the server-rendered front controller
- React 19 islands in TypeScript
- Postgres for content, users, and demo submissions
- A Caddy reverse proxy named `canary` that exposes `demo.localhost`
- A plain PHP fallback for bots, Lynx, and no-JS browsers

The goal is to keep the page static-first, then hydrate only the interactive islands.

## What Happens Where

```text
Browser -> canary (Caddy)
         -> php:9000 for HTML, SVGs, and JSON APIs
         -> react:80 for /assets/app.js
         -> db:5432 for sheets, auth, inventory, orders, hashes, and GIS rows
```

The details are documented in [DATA-FLOW.md](./DATA-FLOW.md).

## Layout

- `php/` is the PHP runtime and app source
- `react/` is the React runtime that builds and serves the island bundle
- `db/` contains the Postgres init SQL
- `proxy/` contains the Caddy config for local DNS-style routing

## Local URL

Open:

`http://demo.localhost`

Plain HTML mode:

`http://demo.localhost/?view=plain`

## Run

1. Copy `.env.example` to `.env`
2. Start the stack:

```bash
make up
```

The site opens on:

```text
http://demo.localhost
```

If local DNS does not resolve that host name, use:

```text
http://localhost
```

Plain/no-JS mode:

```text
http://demo.localhost/?view=plain
```

If your machine does not resolve `demo.localhost`, add:

```text
127.0.0.1 demo.localhost
```

## Health Check

After the stack is up:

```bash
make health
```

That checks:

- `/`
- `/assets/app.js`
- `/api/live.php`

against the browser-facing proxy.

## What talks to what

- Browser -> `canary` on port 80
- `canary` -> `php` via FastCGI
- `canary` -> `react` for `/assets/*`
- `php` -> `db` for content, auth, and form storage

## Accessibility and No-JS

- PHP renders the full document shell before any JS loads.
- The bot/plain path is selected for `?view=plain` and common crawler user agents.
- Every important demo still has an HTML form or static representation.
- React only enhances the already-usable markup.

See [DATA-FLOW.md](./DATA-FLOW.md) for the per-demo exchanges.

## Notes

- There is no monorepo tool here.
- The PHP app and the React app have their own Dockerfiles and their own runtime images.
- Both runtime images include `nano` so container shell sessions have syntax highlighting and sane defaults.
- The React bundle is static and served from the `react` container.
- The PHP page still renders useful HTML if React never loads.
- The page styling includes clearer focus states, deeper surfaces, and better code-block presentation.

## AWS Deployment

This stack maps cleanly to AWS because the services are already separated:

- `db` can run on RDS Postgres or on a managed container with persistent storage.
- `php` can run in ECS/Fargate or EC2 as the PHP-FPM runtime.
- `react` can run in ECS/Fargate or be prebuilt and served from object storage/CDN if you prefer.
- `canary` can sit behind an Application Load Balancer as the only public entrypoint.

The minimum deployment shape is:

```text
ALB -> canary -> php, react, db
```

Keep the same service boundaries and environment variables:

```text
DB_HOST
DB_PORT
DB_NAME
DB_USER
DB_PASSWORD
APP_URL
SESSION_NAME
APP_SECRET
```

For production:

- set `APP_URL` to the deployed HTTPS origin
- set `APP_SECRET` to a strong secret
- use HTTPS so auth cookies can be marked secure
- keep `canary` as the only public-facing service

## Docs

- [Architecture](./ARCHITECTURE.md)
- [PHP Runtime](./php/README.md)
- [React Runtime](./react/README.md)
- [Postgres Seed](./db/README.md)
- [Proxy](./proxy/README.md)
