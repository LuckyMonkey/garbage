<?php
declare(strict_types=1);

namespace Demo;

function auth_cookie_value(array $user): string
{
    return issue_auth_cookie($user);
}

function hash_file_payload(string $name, string $mimeType, string $content): array
{
    $size = strlen($content);
    return [
        'file_name' => basename($name),
        'original_name' => $name,
        'mime_type' => $mimeType,
        'size_bytes' => $size,
        'sha256' => hash('sha256', $content),
        'md5' => md5($content),
    ];
}

function sort_file_names(array $files): array
{
    $groups = [
        'code' => ['php', 'ts', 'tsx', 'js', 'jsx', 'css', 'html', 'json', 'md'],
        'images' => ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'],
        'docs' => ['pdf', 'txt', 'rtf'],
        'data' => ['csv', 'ods', 'xls', 'xlsx'],
        'archive' => ['zip', 'tar', 'gz', '7z'],
    ];

    $sorted = [];
    foreach ($files as $file) {
        $name = trim((string) ($file['name'] ?? $file));
        if ($name === '') {
            continue;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $category = 'other';
        foreach ($groups as $label => $extensions) {
            if (in_array($ext, $extensions, true)) {
                $category = $label;
                break;
            }
        }
        $sorted[$category][] = $name;
    }

    return [
        'groups' => $groups,
        'sorted' => $sorted,
    ];
}

function checkout_quote(array $items, int $shippingCents, int $discountCents): array
{
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += ((int) ($item['price_cents'] ?? 0)) * max(1, (int) ($item['quantity'] ?? 1));
    }

    $tax = (int) round($subtotal * 0.0875);
    $total = max(0, $subtotal + $shippingCents + $tax - $discountCents);

    return [
        'subtotal_cents' => $subtotal,
        'tax_cents' => $tax,
        'shipping_cents' => $shippingCents,
        'discount_cents' => $discountCents,
        'total_cents' => $total,
    ];
}

function scale_recipe(array $ingredients, int $baseServings, int $targetServings): array
{
    return array_map(static function (array $ingredient) use ($baseServings, $targetServings): array {
        $amount = (float) ($ingredient['amount'] ?? 0);
        return [
            'name' => (string) ($ingredient['name'] ?? ''),
            'unit' => (string) ($ingredient['unit'] ?? ''),
            'amount' => $amount,
            'scaled_amount' => ($amount / max(1, $baseServings)) * $targetServings,
        ];
    }, $ingredients);
}

