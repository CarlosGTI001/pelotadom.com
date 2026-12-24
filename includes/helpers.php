<?php
declare(strict_types=1);

/**
 * Helpers globales de PelotaDom.com: escape seguro, URLs, SEO, JSON-LD,
 * consultas de datos y slots publicitarios AdSense.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_url(string $path = '/'): string
{
    global $config;
    $base = rtrim($config['site_url'], '/');
    if ($path === '' || $path === '/') {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        return '/';
    }
    return '/' . ltrim($path, '/');
}

function is_active(string $prefix, bool $exact = false): bool
{
    global $currentPath;
    if ($exact) {
        return $currentPath === $prefix;
    }
    return $currentPath === $prefix || str_starts_with($currentPath, rtrim($prefix, '/') . '/');
}

function get_teams_by_tournament(string $tournamentSlug): array
{
    global $teams;
    $filtered = array_filter(
        $teams,
        static fn(array $team): bool => in_array($tournamentSlug, $team['tournaments'], true)
    );

    // Ordenar primero por títulos en ese torneo (desc) y luego alfabéticamente
    uasort($filtered, static function (array $a, array $b) use ($tournamentSlug): int {
        $ta = $a['titles'][$tournamentSlug] ?? 0;
        $tb = $b['titles'][$tournamentSlug] ?? 0;
        if ($ta !== $tb) {
            return $tb <=> $ta;
        }
        return strcmp($a['name'], $b['name']);
    });

    return $filtered;
}

function get_lidom_teams(): array
{
    return get_teams_by_tournament('lidom');
}

function get_total_titles(array $team): int
{
    return array_sum($team['titles'] ?? []);
}

function render_ad_slot(string $slotKey, string $format = 'horizontal'): void
{
    global $config;
    $slotId = $config['ads']['slots'][$slotKey] ?? '';
    include __DIR__ . '/ad-slot.php';
}

function render_breadcrumbs(array $items): void
{
    if (empty($items)) {
        return;
    }
    echo '<nav class="breadcrumbs" aria-label="Ruta de navegación"><ol>';
    $lastIndex = count($items) - 1;
    foreach ($items as $index => $item) {
        $isLast = ($index === $lastIndex);
        echo '<li>';
        if (!$isLast && !empty($item['url'])) {
            echo '<a href="' . e(url($item['url'])) . '">' . e($item['label']) . '</a>';
        } else {
            echo '<span aria-current="page">' . e($item['label']) . '</span>';
        }
        echo '</li>';
    }
    echo '</ol></nav>';
}

function build_breadcrumb_schema(array $items): array
{
    $list = [];
    foreach ($items as $i => $item) {
        $entry = [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $item['label'],
        ];
        if (!empty($item['url'])) {
            $entry['item'] = site_url($item['url']);
        }
        $list[] = $entry;
    }

    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

function build_faq_schema(array $faqs): array
{
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $faq['a'],
            ],
        ];
    }

    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function render_json_ld(array $schemas): void
{
    foreach ($schemas as $schema) {
        if (empty($schema)) {
            continue;
        }
        echo '<script type="application/ld+json">'
            . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . "</script>\n";
    }
}

function render_view(string $viewFile, array $data = []): void
{
    global $config, $tournaments, $teams, $stadiums, $currentPath;
    extract($data, EXTR_SKIP);

    $seo = array_merge([
        'title'       => $config['site_name'] . ' — ' . $config['site_tagline'],
        'description' => 'Enciclopedia del béisbol dominicano e internacional: equipos, campeones, estadios y formato de LIDOM, Serie del Caribe y Clásico Mundial.',
        'canonical'   => site_url($currentPath),
        'og_type'     => 'website',
        'robots'      => 'index, follow',
        'schemas'     => [],
    ], $seo ?? []);

    include __DIR__ . '/header.php';
    include __DIR__ . '/../views/' . $viewFile;
    include __DIR__ . '/footer.php';
}
