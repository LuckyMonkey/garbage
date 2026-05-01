<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support.php';

use function Demo\e;

$variant = strtolower((string) ($_GET['variant'] ?? 'gradient'));
$title = (string) ($_GET['title'] ?? 'PHP image demo');
$accent = preg_match('/^[0-9a-fA-F]{6}$/', (string) ($_GET['accent'] ?? '22c55e')) ? (string) $_GET['accent'] : '22c55e';
$accent = '#' . ltrim($accent, '#');
$overlay = preg_match('/^[0-9a-fA-F]{6}$/', (string) ($_GET['overlay'] ?? '0f172a')) ? (string) $_GET['overlay'] : '0f172a';
$overlay = '#' . ltrim($overlay, '#');
$slug = preg_replace('/[^a-z0-9]+/i', ' ', strtolower($title)) ?: 'demo';
$slug = trim($slug);

header('Content-Type: image/svg+xml; charset=utf-8');

$svg = match ($variant) {
    'portrait' => render_portrait_svg($title, $accent),
    'chart' => render_chart_svg($title, $accent),
    'barcode' => render_barcode_svg($title, $accent),
    'qr' => render_qr_svg($title, $accent),
    default => render_gradient_svg($title, $accent, $overlay),
};

echo $svg;

function render_gradient_svg(string $title, string $accent, string $overlay): string
{
    $safeTitle = e($title);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" role="img" aria-labelledby="title desc">
  <title id="title">{$safeTitle}</title>
  <desc id="desc">A gradient style PHP generated image.</desc>
  <defs>
    <linearGradient id="bg" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="{$accent}" />
      <stop offset="100%" stop-color="{$overlay}" />
    </linearGradient>
  </defs>
  <rect width="1200" height="700" rx="48" fill="url(#bg)" />
  <circle cx="950" cy="180" r="120" fill="white" opacity="0.12" />
  <circle cx="1020" cy="500" r="210" fill="white" opacity="0.08" />
  <text x="90" y="170" fill="white" font-family="Inter, Arial, sans-serif" font-size="68" font-weight="800">{$safeTitle}</text>
  <text x="90" y="250" fill="white" opacity="0.86" font-family="Inter, Arial, sans-serif" font-size="28">Rendered by PHP and embedded as an image endpoint.</text>
  <rect x="90" y="330" width="270" height="72" rx="24" fill="white" opacity="0.2" />
  <text x="130" y="377" fill="white" font-family="Inter, Arial, sans-serif" font-size="24" font-weight="700">Server side SVG</text>
</svg>
SVG;
}

function render_portrait_svg(string $title, string $accent): string
{
    $safeTitle = e($title);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" role="img" aria-labelledby="title desc">
  <title id="title">{$safeTitle}</title>
  <desc id="desc">A portrait style PHP generated image.</desc>
  <defs>
    <linearGradient id="bg" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="#0f172a" />
      <stop offset="100%" stop-color="#111827" />
    </linearGradient>
  </defs>
  <rect width="1200" height="700" rx="48" fill="url(#bg)" />
  <circle cx="300" cy="350" r="170" fill="{$accent}" opacity="0.2" />
  <circle cx="300" cy="320" r="120" fill="none" stroke="{$accent}" stroke-width="18" />
  <circle cx="300" cy="300" r="56" fill="{$accent}" />
  <rect x="460" y="170" width="520" height="68" rx="20" fill="white" opacity="0.92" />
  <rect x="460" y="260" width="450" height="28" rx="14" fill="white" opacity="0.64" />
  <rect x="460" y="310" width="390" height="28" rx="14" fill="white" opacity="0.46" />
  <rect x="460" y="360" width="320" height="28" rx="14" fill="white" opacity="0.28" />
  <text x="500" y="214" fill="#0f172a" font-family="Inter, Arial, sans-serif" font-size="32" font-weight="700">{$safeTitle}</text>
  <text x="500" y="620" fill="white" opacity="0.8" font-family="Inter, Arial, sans-serif" font-size="24">PHP image demo</text>
</svg>
SVG;
}

function render_chart_svg(string $title, string $accent): string
{
    $safeTitle = e($title);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" role="img" aria-labelledby="title desc">
  <title id="title">{$safeTitle}</title>
  <desc id="desc">A chart style PHP generated image.</desc>
  <defs>
    <linearGradient id="bg" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="#04111f" />
      <stop offset="100%" stop-color="#0f172a" />
    </linearGradient>
  </defs>
  <rect width="1200" height="700" rx="48" fill="url(#bg)" />
  <polyline fill="none" stroke="{$accent}" stroke-width="14" stroke-linecap="round" stroke-linejoin="round"
    points="120,530 260,470 390,490 520,360 650,390 780,260 910,300 1040,180" />
  <rect x="120" y="110" width="290" height="88" rx="24" fill="white" opacity="0.08" />
  <text x="160" y="165" fill="white" font-family="Inter, Arial, sans-serif" font-size="30" font-weight="700">{$safeTitle}</text>
  <g fill="white" opacity="0.15">
    <rect x="120" y="610" width="960" height="8" rx="4" />
    <rect x="120" y="560" width="960" height="8" rx="4" />
    <rect x="120" y="510" width="960" height="8" rx="4" />
    <rect x="120" y="460" width="960" height="8" rx="4" />
  </g>
</svg>
SVG;
}

function render_barcode_svg(string $title, string $accent): string
{
    $safeTitle = e($title);
    $seed = hash('sha256', $title, true);
    $bars = [];
    for ($i = 0; $i < 64; $i++) {
        $byte = ord($seed[$i % strlen($seed)]);
        $bars[] = ($byte % 4) + 1;
    }

    $x = 90;
    $width = array_sum($bars) * 8 + count($bars) * 8;

    $rects = '';
    foreach ($bars as $index => $barWidth) {
        $h = ($index % 2 === 0) ? 320 : 260;
        $rects .= sprintf('<rect x="%d" y="%d" width="%d" height="%d" rx="2" fill="%s" />', $x, 180, $barWidth * 6, $h, $accent);
        $x += ($barWidth * 6) + 4;
    }

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" role="img" aria-labelledby="title desc">
  <title id="title">{$safeTitle}</title>
  <desc id="desc">A barcode style PHP generated image.</desc>
  <rect width="1200" height="700" rx="48" fill="#0f172a" />
  <rect x="80" y="120" width="1040" height="460" rx="36" fill="#020617" stroke="rgba(255,255,255,0.08)" />
  {$rects}
  <text x="90" y="610" fill="white" font-family="Inter, Arial, sans-serif" font-size="28" font-weight="700">{$safeTitle}</text>
  <text x="90" y="648" fill="white" opacity="0.62" font-family="Inter, Arial, sans-serif" font-size="18">Barcode style SVG generated by PHP</text>
</svg>
SVG;
}

function render_qr_svg(string $title, string $accent): string
{
    $safeTitle = e($title);
    $size = 29;
    $matrix = array_fill(0, $size, array_fill(0, $size, 0));
    $bits = str_split(hash('sha256', $title . '|' . $accent));
    $bitIndex = 0;

    $placeFinder = static function (int $x, int $y) use (&$matrix): void {
        for ($row = 0; $row < 7; $row++) {
            for ($col = 0; $col < 7; $col++) {
                $isBorder = $row === 0 || $row === 6 || $col === 0 || $col === 6;
                $isInner = $row >= 2 && $row <= 4 && $col >= 2 && $col <= 4;
                $matrix[$y + $row][$x + $col] = ($isBorder || $isInner) ? 1 : 0;
            }
        }
    };

    $placeFinder(0, 0);
    $placeFinder($size - 7, 0);
    $placeFinder(0, $size - 7);

    for ($row = 0; $row < $size; $row++) {
        for ($col = 0; $col < $size; $col++) {
            $protected =
                ($row < 7 && $col < 7) ||
                ($row < 7 && $col >= $size - 7) ||
                ($row >= $size - 7 && $col < 7);
            if ($protected) {
                continue;
            }

            $hex = $bits[$bitIndex % count($bits)];
            $value = hexdec($hex) % 2;
            $matrix[$row][$col] = $value;
            $bitIndex++;
        }
    }

    $cell = 18;
    $offset = 136;
    $cells = '';
    for ($row = 0; $row < $size; $row++) {
        for ($col = 0; $col < $size; $col++) {
            if ($matrix[$row][$col] !== 1) {
                continue;
            }
            $x = $offset + $col * $cell;
            $y = $offset + $row * $cell;
            $cells .= sprintf('<rect x="%d" y="%d" width="%d" height="%d" rx="3" fill="%s" />', $x, $y, $cell - 1, $cell - 1, $accent);
        }
    }

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" role="img" aria-labelledby="title desc">
  <title id="title">{$safeTitle}</title>
  <desc id="desc">A QR style PHP generated image.</desc>
  <rect width="1200" height="700" rx="48" fill="#f8fafc" />
  <rect x="110" y="100" width="560" height="560" rx="32" fill="white" stroke="rgba(15,23,42,0.1)" />
  {$cells}
  <rect x="132" y="132" width="96" height="96" rx="18" fill="white" />
  <rect x="132" y="132" width="96" height="96" rx="18" fill="none" stroke="{$accent}" stroke-width="16" />
  <rect x="876" y="132" width="96" height="96" rx="18" fill="white" />
  <rect x="876" y="132" width="96" height="96" rx="18" fill="none" stroke="{$accent}" stroke-width="16" />
  <rect x="132" y="504" width="96" height="96" rx="18" fill="white" />
  <rect x="132" y="504" width="96" height="96" rx="18" fill="none" stroke="{$accent}" stroke-width="16" />
  <text x="740" y="195" fill="#0f172a" font-family="Inter, Arial, sans-serif" font-size="36" font-weight="800">{$safeTitle}</text>
  <text x="740" y="252" fill="#475569" font-family="Inter, Arial, sans-serif" font-size="22">QR style SVG generated by PHP</text>
  <rect x="740" y="310" width="300" height="8" rx="4" fill="{$accent}" />
  <rect x="740" y="348" width="240" height="8" rx="4" fill="#cbd5e1" />
  <rect x="740" y="386" width="180" height="8" rx="4" fill="#cbd5e1" />
</svg>
SVG;
}

