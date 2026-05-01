# Proxy

`canary` is the browser-facing service.

It listens on port `80` and routes:

- page requests to PHP-FPM
- `/assets/*` to the React runtime

It uses `demo.localhost` so the stack feels like a real subdomain without extra DNS setup.

## Routing Rules

```caddyfile
demo.localhost {
  @assets path /assets/*
  handle @assets {
    reverse_proxy react:80
  }

  handle {
    try_files {path} {path}/ /index.php?{query}
    php_fastcgi php:9000
  }
}
```

That means:

- `/assets/app.js` comes from the React runtime
- `/site.css`, `/image.php`, and `/api/*.php` are handled by PHP
- `/` is rendered by `index.php`

The proxy is the only host port exposed to the browser.

If your machine does not resolve `demo.localhost` automatically, add:

```text
127.0.0.1 demo.localhost
```
