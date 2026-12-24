<?php
declare(strict_types=1);

/**
 * Helpers globales de PelotaDom.com: escape seguro, URLs, SEO, JSON-LD,
 * consultas de datos (torneos, equipos, partidos, posiciones, rosters) y AdSense.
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

function format_es_date(string $isoDate): string
{
    static $months = [
        '01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr',
        '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
        '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic',
    ];
    $parts = explode('-', $isoDate);
    if (count($parts) !== 3) {
        return $isoDate;
    }
    $m = $months[$parts[1]] ?? $parts[1];
    return ltrim($parts[2], '0') . ' ' . $m . ' ' . $parts[0];
}

function format_month_label(string $ym): string
{
    static $months = [
        '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
        '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
        '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre',
    ];
    $parts = explode('-', $ym);
    if (count($parts) !== 2) {
        return $ym;
    }
    return ($months[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
}

function get_teams_by_tournament(string $tournamentSlug): array
{
    global $teams;
    $filtered = array_filter(
        $teams,
        static fn(array $team): bool => in_array($tournamentSlug, $team['tournaments'], true)
    );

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

function get_games_by_tournament(string $tournamentSlug, ?string $status = null): array
{
    global $games;
    $list = array_filter($games, static function (array $g) use ($tournamentSlug, $status): bool {
        if ($g['tournament'] !== $tournamentSlug) {
            return false;
        }
        if ($status !== null && $g['status'] !== $status) {
            return false;
        }
        return true;
    });

    usort($list, static function (array $a, array $b) use ($status): int {
        $cmp = strcmp($a['date'] . ' ' . $a['time'], $b['date'] . ' ' . $b['time']);
        return ($status === 'final') ? -$cmp : $cmp;
    });

    return $list;
}

function get_games_by_team(string $teamSlug, ?string $status = null): array
{
    global $games;
    $list = array_filter($games, static function (array $g) use ($teamSlug, $status): bool {
        if ($g['away'] !== $teamSlug && $g['home'] !== $teamSlug) {
            return false;
        }
        if ($status !== null && $g['status'] !== $status) {
            return false;
        }
        return true;
    });

    usort($list, static function (array $a, array $b) use ($status): int {
        $cmp = strcmp($a['date'] . ' ' . $a['time'], $b['date'] . ' ' . $b['time']);
        return ($status === 'final') ? -$cmp : $cmp;
    });

    return $list;
}

function get_sibling_games(array $game): array
{
    global $games;
    return array_values(array_filter($games, static function (array $g) use ($game): bool {
        return $g['tournament'] === $game['tournament']
            && $g['date'] === $game['date']
            && $g['id'] !== $game['id'];
    }));
}

function get_team_standing_snapshot(string $teamSlug): ?array
{
    global $standings;
    foreach ($standings as $tSlug => $tData) {
        foreach ($tData['rounds'] as $round) {
            foreach ($round['rows'] as $pos => $row) {
                if ($row['team'] === $teamSlug) {
                    return [
                        'tournament' => $tSlug,
                        'round'      => $round['title'],
                        'position'   => $pos + 1,
                        'row'        => $row,
                    ];
                }
            }
        }
    }
    return null;
}

function render_game_card(array $game): void
{
    global $teams, $tournaments;
    include __DIR__ . '/game-card.php';
}

function render_mini_standings(string $tournamentSlug, int $roundIndex = 0, ?string $titleOverride = null): void
{
    global $standings, $teams, $tournaments;
    if (!isset($standings[$tournamentSlug]['rounds'][$roundIndex])) {
        return;
    }
    $roundData      = $standings[$tournamentSlug]['rounds'][$roundIndex];
    $tournamentMeta = $tournaments[$tournamentSlug] ?? null;
    $boxTitle       = $titleOverride ?? $roundData['title'];
    include __DIR__ . '/mini-standings.php';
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
    global $config, $tournaments, $teams, $stadiums, $standings, $games, $rosters, $currentPath;
    extract($data, EXTR_SKIP);

    $seo = array_merge([
        'title'       => $config['site_name'] . ' — ' . $config['site_tagline'],
        'description' => 'Resultados, calendario, tabla de posiciones, equipos y estadios de la LIDOM, Serie del Caribe y Clásico Mundial de Béisbol.',
        'canonical'   => site_url($currentPath),
        'og_type'     => 'website',
        'robots'      => 'index, follow',
        'schemas'     => [],
    ], $seo ?? []);

    include __DIR__ . '/header.php';
    include __DIR__ . '/../views/' . $viewFile;
    include __DIR__ . '/footer.php';
}
