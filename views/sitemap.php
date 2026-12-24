<?php
declare(strict_types=1);
/**
 * Sitemap XML dinámico y completo de PelotaDom.com.
 * Incluye portada, torneos + 7 subvistas, partidos, equipos, estadios, comparador y páginas legales.
 */
header('Content-Type: application/xml; charset=utf-8');

$today = date('Y-m-d');
$urls  = [
    ['loc' => site_url('/'),          'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => site_url('/torneos'),   'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => site_url('/equipos'),   'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => site_url('/estadios'),  'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => site_url('/comparar'),  'priority' => '0.8', 'changefreq' => 'monthly'],
];

foreach ($tournaments as $t) {
    $base = '/torneos/' . $t['slug'];
    $urls[] = ['loc' => site_url($base),                 'priority' => '0.9', 'changefreq' => 'daily'];
    $urls[] = ['loc' => site_url($base . '/posiciones'), 'priority' => '0.9', 'changefreq' => 'daily'];
    $urls[] = ['loc' => site_url($base . '/calendario'), 'priority' => '0.9', 'changefreq' => 'daily'];
    $urls[] = ['loc' => site_url($base . '/resultados'), 'priority' => '0.9', 'changefreq' => 'daily'];
    $urls[] = ['loc' => site_url($base . '/equipos'),    'priority' => '0.8', 'changefreq' => 'monthly'];
    $urls[] = ['loc' => site_url($base . '/campeones'),  'priority' => '0.9', 'changefreq' => 'monthly'];
    $urls[] = ['loc' => site_url($base . '/formato'),    'priority' => '0.8', 'changefreq' => 'monthly'];
}

foreach ($games as $g) {
    $urls[] = ['loc' => site_url('/partidos/' . $g['id']), 'priority' => '0.7', 'changefreq' => 'daily'];
}

foreach ($teams as $team) {
    $urls[] = ['loc' => site_url('/equipos/' . $team['slug']), 'priority' => '0.8', 'changefreq' => 'monthly'];
}

foreach ($stadiums as $st) {
    $urls[] = ['loc' => site_url('/estadios/' . $st['slug']), 'priority' => '0.7', 'changefreq' => 'monthly'];
}

foreach (['/nosotros', '/contacto', '/privacidad', '/terminos'] as $legal) {
    $urls[] = ['loc' => site_url($legal), 'priority' => '0.4', 'changefreq' => 'yearly'];
}

echo '<' . '?xml version="1.0" encoding="UTF-8"?' . ">\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $item) {
    echo "  <url>\n";
    echo '    <loc>' . e($item['loc']) . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo '    <changefreq>' . $item['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $item['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
