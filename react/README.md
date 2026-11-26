# React Runtime

This container builds the React 19 bundle and serves it from Nginx.

Responsibilities:

- hydrate islands when the server HTML already matches
- mount the more dynamic islands where the fallback markup intentionally differs
- keep TypeScript strict
- import Font Awesome for icon-based demo controls

The runtime is intentionally separate from PHP.

The image also includes `nano`, so the container is easier to inspect and edit when you exec into it.

## Boot Pattern

React does not own the page shell. It attaches to server-rendered containers with `data-island`.

```ts
document.querySelectorAll<HTMLElement>('[data-island]').forEach((node) => {
  const name = node.dataset.island ?? '';
  const mountIsland = islands[name];
  if (mountIsland) mountIsland(node);
});
```

That means:

- PHP renders the HTML first
- React hydrates the islands that match the server markup
- React mounts the islands that are intentionally more dynamic
- no-JS browsers still get a complete page

## What Each Island Talks To

- `theme-toggle` -> `/api/theme.php`
- `auth-login` -> `/api/login.php` and `/api/logout.php`
- `feedback-form` -> `/api/feedback.php`
- `checkout-demo` -> `/api/checkout.php`
- `file-sorter` -> `/api/filesort.php`
- `file-hasher` -> `/api/file-hash.php`
- `inventory-counter` -> `/api/inventory-adjust.php`
- `gis-demo` -> Leaflet plus GIS rows from PHP props
- `use-demo` -> `/api/live.php`

## Why React Exists Here

React is used for:

- richer stateful interactions
- browser-side math
- map rendering
- promise-based live data reading
- ergonomic form enhancement

It is not the source of truth for the data.

## Build

The bundle is emitted as:

- `/assets/app.js`

That fixed path keeps the PHP template simple.

The bundle is loaded by PHP only when the browser is not in plain mode.

## Source shape

- `src/main.tsx` boots the app
- `src/boot.ts` finds the islands in the DOM
- `src/islands/*` contains the hydration components

## Accessibility

Every island has a server-rendered fallback in `php/public/index.php`.
The browser can still use the page without JavaScript because the PHP forms and lists remain present.

## Visual Layer

The React bundle inherits the server styling, so the improved card surfaces, focus rings, and code blocks are applied whether an island is hydrated or not.
