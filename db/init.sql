CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE IF NOT EXISTS demo_sheets (
  sheet_key TEXT PRIMARY KEY,
  sheet_type TEXT NOT NULL,
  title TEXT NOT NULL,
  summary TEXT NOT NULL,
  sort_order INTEGER NOT NULL DEFAULT 0,
  payload JSONB NOT NULL DEFAULT '{}'::jsonb,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_users (
  id BIGSERIAL PRIMARY KEY,
  email TEXT NOT NULL UNIQUE,
  display_name TEXT NOT NULL,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'member',
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_calendar_events (
  id BIGSERIAL PRIMARY KEY,
  title TEXT NOT NULL,
  starts_at TIMESTAMPTZ NOT NULL,
  ends_at TIMESTAMPTZ NOT NULL,
  color TEXT NOT NULL DEFAULT '#0f766e',
  notes TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS demo_feedback (
  id BIGSERIAL PRIMARY KEY,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  topic TEXT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_inventory_items (
  id BIGSERIAL PRIMARY KEY,
  sku TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  category TEXT NOT NULL,
  stock INTEGER NOT NULL DEFAULT 0,
  min_stock INTEGER NOT NULL DEFAULT 0,
  unit TEXT NOT NULL DEFAULT 'each',
  barcode_value TEXT NOT NULL,
  qr_value TEXT NOT NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_checkout_orders (
  id BIGSERIAL PRIMARY KEY,
  order_ref TEXT NOT NULL UNIQUE,
  customer_name TEXT NOT NULL,
  email TEXT NOT NULL,
  currency TEXT NOT NULL DEFAULT 'USD',
  subtotal_cents INTEGER NOT NULL,
  tax_cents INTEGER NOT NULL,
  shipping_cents INTEGER NOT NULL,
  discount_cents INTEGER NOT NULL,
  total_cents INTEGER NOT NULL,
  payload JSONB NOT NULL DEFAULT '{}'::jsonb,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_file_batches (
  id BIGSERIAL PRIMARY KEY,
  batch_ref TEXT NOT NULL UNIQUE,
  title TEXT NOT NULL,
  payload JSONB NOT NULL DEFAULT '{}'::jsonb,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_file_hashes (
  id BIGSERIAL PRIMARY KEY,
  file_name TEXT NOT NULL,
  original_name TEXT NOT NULL,
  mime_type TEXT NOT NULL,
  size_bytes BIGINT NOT NULL,
  sha256 TEXT NOT NULL,
  md5 TEXT NOT NULL,
  payload JSONB NOT NULL DEFAULT '{}'::jsonb,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS demo_geo_sites (
  id BIGSERIAL PRIMARY KEY,
  name TEXT NOT NULL,
  kind TEXT NOT NULL,
  lat DOUBLE PRECISION NOT NULL,
  lng DOUBLE PRECISION NOT NULL,
  notes TEXT NOT NULL DEFAULT '',
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

INSERT INTO demo_sheets (sheet_key, sheet_type, title, summary, sort_order, payload) VALUES
  (
    'page-shell',
    'page',
    'Static HTML first, React islands second',
    'Server-rendered PHP owns the document shell. React only hydrates the interactive pieces.',
    1,
    '{"hero":{"eyebrow":"Docker portable demo","cta":"Hydrate only what needs it","note":"The base page is usable before JavaScript loads."},"highlights":["PHP renders the HTML shell","React 19 hydrates islands","Postgres stores sheet rows and demo data","Caddy routes browser traffic through a single hostname"]}'::jsonb
  ),
  (
    'design-tokens',
    'style',
    'Design tokens',
    'Colors, spacing, typography, and theme state are all represented as content rows.',
    2,
    '{"palette":{"surface":"#0f172a","surfaceAlt":"#111827","ink":"#e5eefc","muted":"#98a2b3","accent":"#22c55e","accent2":"#f97316"},"typography":{"headline":"Inter","body":"Inter","code":"ui-monospace"},"layout":{"radius":"1.25rem","shadow":"0 20px 60px rgba(0,0,0,.18)"}}'::jsonb
  ),
  (
    'meta-sheet',
    'meta',
    'Meta and SEO components',
    'Meta tags, open graph values, and bot-friendly fallbacks come from the database.',
    3,
    '{"description":"A PHP and React islands demo stack that stays useful without JavaScript.","keywords":["PHP","React 19","Postgres","Docker","Hydration"],"og":{"type":"website","title":"PHP React Islands Demo","image":"/image.php?variant=badge&title=PHP%20React%20Islands"}}'::jsonb
  ),
  (
    'react-islands',
    'react',
    'Hydration islands',
    'Theme toggle, auth form, feedback form, calendar, and the React use() demo all live here.',
    4,
    '{"islands":["theme-toggle","auth-login","feedback-form","calendar","use-demo"],"strategy":"Each island is server-rendered in PHP and then hydrated in place."}'::jsonb
  ),
  (
    'feature-grid',
    'examples',
    'Feature examples',
    'The page demonstrates responsive cards, server images, forms, calendar widgets, and auth.',
    5,
    '{"cards":[{"title":"PHP image demos","body":"SVG images are generated on the server and served from /image.php."},{"title":"Bot / Lynx mode","body":"?view=plain disables the React script tag and keeps the page readable."},{"title":"Dark and light themes","body":"Theme choice is persisted in a cookie and enhanced by React."},{"title":"Docker networking","body":"The proxy, PHP, React, and Postgres services communicate by service name."},{"title":"Dense demos","body":"Checkout, file sorting, inventory, barcode/QR, and recipe scaling all run here."}]}'::jsonb
  );

INSERT INTO demo_users (email, display_name, password_hash, role) VALUES
  ('demo@example.com', 'Demo User', crypt('demo123', gen_salt('bf', 10)), 'admin');

INSERT INTO demo_calendar_events (title, starts_at, ends_at, color, notes) VALUES
  ('Architecture review', now() + interval '1 day' + interval '9 hours', now() + interval '1 day' + interval '9 hours 45 minutes', '#0f766e', 'Review service split and deployment shape.'),
  ('Hydration demo', now() + interval '2 day' + interval '13 hours', now() + interval '2 day' + interval '14 hours', '#7c3aed', 'Show how islands mount over server HTML.'),
  ('Form submit smoke test', now() + interval '3 day' + interval '11 hours', now() + interval '3 day' + interval '11 hours 30 minutes', '#ea580c', 'Verify login and feedback endpoints.');

INSERT INTO demo_inventory_items (sku, name, category, stock, min_stock, unit, barcode_value, qr_value) VALUES
  ('SKU-AX14', 'Aluminum cable spool', 'hardware', 42, 10, 'spool', 'AX14-42-HW', 'INV:AX14:42'),
  ('SKU-NB27', 'Notebook set', 'stationery', 118, 25, 'pack', 'NB27-118-ST', 'INV:NB27:118'),
  ('SKU-PM09', 'Pocket monitor', 'electronics', 17, 8, 'unit', 'PM09-17-EL', 'INV:PM09:17'),
  ('SKU-RD51', 'Recipe divider', 'kitchen', 64, 12, 'jar', 'RD51-64-KT', 'INV:RD51:64');

INSERT INTO demo_file_batches (batch_ref, title, payload) VALUES
  ('batch-001', 'Design assets', '{"files":[{"name":"brand-guide.pdf","size":842110},{"name":"logo.svg","size":4412},{"name":"hero-banner.png","size":211430}],"groups":{"docs":["pdf"],"images":["svg","png","jpg","jpeg","webp"],"archive":["zip","tar","gz"],"data":["csv","json","xlsx","ods"],"code":["php","ts","tsx","js","css","html"]}}'::jsonb);

INSERT INTO demo_geo_sites (name, kind, lat, lng, notes) VALUES
  ('Midtown Warehouse', 'inventory', 40.7549, -73.9840, 'Primary stock and barcode origin.'),
  ('Brooklyn Dispatch', 'logistics', 40.6782, -73.9442, 'Same-day packout and routing.'),
  ('Queens Return Hub', 'support', 40.7282, -73.7949, 'Returns, QA, and file intake.'),
  ('Harbor Field Office', 'field', 40.6892, -74.0445, 'GIS demo point for regional operations.');
