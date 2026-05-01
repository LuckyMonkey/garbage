<?php
declare(strict_types=1);

namespace Demo;

use PDO;
use PDOException;

final class Repository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function sheets(): array
    {
        $stmt = $this->pdo->query('SELECT sheet_key, sheet_type, title, summary, sort_order, payload, created_at FROM demo_sheets ORDER BY sort_order ASC, sheet_key ASC');
        return $stmt->fetchAll();
    }

    public function sheetByType(string $type): ?array
    {
        $stmt = $this->pdo->prepare('SELECT sheet_key, sheet_type, title, summary, sort_order, payload, created_at FROM demo_sheets WHERE sheet_type = :type ORDER BY sort_order ASC, sheet_key ASC LIMIT 1');
        $stmt->execute(['type' => $type]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function featureCards(): array
    {
        $sheet = $this->sheetByType('examples');
        $payload = $sheet ? json_decode((string) $sheet['payload'], true, 512, JSON_THROW_ON_ERROR) : [];

        return is_array($payload['cards'] ?? null) ? $payload['cards'] : [];
    }

    public function reactIslands(): array
    {
        $sheet = $this->sheetByType('react');
        $payload = $sheet ? json_decode((string) $sheet['payload'], true, 512, JSON_THROW_ON_ERROR) : [];

        return is_array($payload['islands'] ?? null) ? $payload['islands'] : [];
    }

    public function metaPayload(): array
    {
        $sheet = $this->sheetByType('meta');
        $payload = $sheet ? json_decode((string) $sheet['payload'], true, 512, JSON_THROW_ON_ERROR) : [];

        return is_array($payload) ? $payload : [];
    }

    public function latestEvents(): array
    {
        $stmt = $this->pdo->query('SELECT id, title, starts_at, ends_at, color, notes FROM demo_calendar_events ORDER BY starts_at ASC LIMIT 12');
        return $stmt->fetchAll();
    }

    public function authUser(string $email, string $password): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, display_name, role
             FROM demo_users
             WHERE email = :email
               AND password_hash = crypt(:password, password_hash)
             LIMIT 1'
        );
        $stmt->execute(['email' => $email, 'password' => $password]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function userById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, email, display_name, role FROM demo_users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function counts(): array
    {
        $counts = [];
        foreach (['demo_sheets', 'demo_users', 'demo_calendar_events', 'demo_feedback', 'demo_inventory_items', 'demo_checkout_orders', 'demo_file_batches'] as $table) {
            $counts[$table] = (int) $this->pdo->query(sprintf('SELECT COUNT(*) FROM %s', $table))->fetchColumn();
        }

        return $counts;
    }

    public function inventoryItems(): array
    {
        $stmt = $this->pdo->query('SELECT id, sku, name, category, stock, min_stock, unit, barcode_value, qr_value FROM demo_inventory_items ORDER BY category, name');
        return $stmt->fetchAll();
    }

    public function inventoryItemBySku(string $sku): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, sku, name, category, stock, min_stock, unit, barcode_value, qr_value FROM demo_inventory_items WHERE sku = :sku LIMIT 1');
        $stmt->execute(['sku' => $sku]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function updateInventoryStock(int $id, int $delta): ?array
    {
        $stmt = $this->pdo->prepare('UPDATE demo_inventory_items SET stock = GREATEST(0, stock + :delta) WHERE id = :id RETURNING id, sku, name, category, stock, min_stock, unit, barcode_value, qr_value');
        $stmt->execute(['delta' => $delta, 'id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function storeCheckoutOrder(array $payload): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO demo_checkout_orders
                (order_ref, customer_name, email, currency, subtotal_cents, tax_cents, shipping_cents, discount_cents, total_cents, payload)
             VALUES
                (:order_ref, :customer_name, :email, :currency, :subtotal_cents, :tax_cents, :shipping_cents, :discount_cents, :total_cents, CAST(:payload AS jsonb))
             RETURNING id, order_ref, total_cents'
        );
        $stmt->execute([
            'order_ref' => $payload['order_ref'],
            'customer_name' => $payload['customer_name'],
            'email' => $payload['email'],
            'currency' => $payload['currency'],
            'subtotal_cents' => $payload['subtotal_cents'],
            'tax_cents' => $payload['tax_cents'],
            'shipping_cents' => $payload['shipping_cents'],
            'discount_cents' => $payload['discount_cents'],
            'total_cents' => $payload['total_cents'],
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);

        $row = $stmt->fetch();
        return $row === false ? $payload : array_merge($payload, ['id' => (int) $row['id']]);
    }

    public function storeFileBatch(string $title, array $payload): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO demo_file_batches (batch_ref, title, payload)
             VALUES (:batch_ref, :title, CAST(:payload AS jsonb))
             RETURNING id, batch_ref'
        );
        $batchRef = 'batch-' . substr(bin2hex(random_bytes(4)), 0, 8);
        $stmt->execute([
            'batch_ref' => $batchRef,
            'title' => $title,
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);
        $row = $stmt->fetch();

        return [
            'id' => (int) ($row['id'] ?? 0),
            'batch_ref' => $batchRef,
            'title' => $title,
            'payload' => $payload,
        ];
    }

    public function fileBatch(): ?array
    {
        $stmt = $this->pdo->query('SELECT batch_ref, title, payload FROM demo_file_batches ORDER BY created_at DESC LIMIT 1');
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function storeFileHash(array $payload): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO demo_file_hashes
                (file_name, original_name, mime_type, size_bytes, sha256, md5, payload)
             VALUES
                (:file_name, :original_name, :mime_type, :size_bytes, :sha256, :md5, CAST(:payload AS jsonb))
             RETURNING id'
        );
        $stmt->execute([
            'file_name' => $payload['file_name'],
            'original_name' => $payload['original_name'],
            'mime_type' => $payload['mime_type'],
            'size_bytes' => $payload['size_bytes'],
            'sha256' => $payload['sha256'],
            'md5' => $payload['md5'],
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);
        $id = (int) ($stmt->fetchColumn() ?: 0);

        return array_merge($payload, ['id' => $id]);
    }

    public function geoSites(): array
    {
        $stmt = $this->pdo->query('SELECT id, name, kind, lat, lng, notes FROM demo_geo_sites ORDER BY created_at ASC');
        return $stmt->fetchAll();
    }

    public function storeFeedback(string $name, string $email, string $topic, string $message): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO demo_feedback (name, email, topic, message)
             VALUES (:name, :email, :topic, :message)
             RETURNING id'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'topic' => $topic,
            'message' => $message,
        ]);

        $id = $stmt->fetchColumn();
        return (int) ($id ?: 0);
    }
}
