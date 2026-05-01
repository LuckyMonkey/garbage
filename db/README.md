# Postgres

The database seed is in `init.sql`.

It creates:

- `demo_sheets`
- `demo_users`
- `demo_calendar_events`
- `demo_feedback`

The demo user is:

- email: `demo@example.com`
- password: `demo123`

The sheets table is the content source for the main page sections.

## Tables and Consumers

```text
demo_sheets          -> page shell, style tokens, meta, island config, feature cards
demo_users           -> login verification and signed-cookie issuance
demo_calendar_events -> calendar widget
demo_feedback        -> feedback form
demo_inventory_items -> inventory counter and barcode / QR previews
demo_checkout_orders -> checkout submissions
demo_file_batches    -> file sorter batches
demo_file_hashes    -> file hasher audit records
demo_geo_sites       -> GIS map markers
```

## Example Exchange

When checkout submits:

1. React posts JSON to `/api/checkout.php`.
2. PHP validates and computes totals.
3. PHP inserts a row into `demo_checkout_orders`.
4. PHP returns JSON to React or redirects back to the page for no-JS mode.

That same pattern is repeated for feedback, file sorting, and file hashing.
