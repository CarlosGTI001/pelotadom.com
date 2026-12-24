<?php
declare(strict_types=1);
/**
 * Encabezado y pestañas compartidas para las 4 vistas de cada torneo.
 * Variables esperadas: $tournament, $activeTab, $breadcrumbs
 */
$baseSlug = '/torneos/' . $tournament['slug'];
?>
<section class="page-hero" style="--accent: <?= e($tournament['accent']) ?>">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <div class="page-hero__top">
            <div>
                <span class="badge badge--light"><?= e($tournament['badge']) ?></span>
                <h1><?= e($tournament['name']) ?></h1>
                <p class="page-hero__lead"><?= e($tournament['summary']) ?></p>
            </div>
            <dl class="kpi-strip">
                <div><dt>Fundación</dt><dd><?= e((string) $tournament['founded']) ?></dd></div>
                <div><dt>Época</dt><dd><?= e($tournament['season_span']) ?></dd></div>
                <div><dt>Campeón vigente</dt><dd><?= e($tournament['current_champion']) ?></dd></div>
            </dl>
        </div>

        <nav class="tab-nav" aria-label="Secciones del torneo">
            <a href="<?= e(url($baseSlug)) ?>" class="<?= $activeTab === 'resumen' ? 'is-active' : '' ?>">Resumen</a>
            <a href="<?= e(url($baseSlug . '/equipos')) ?>" class="<?= $activeTab === 'equipos' ? 'is-active' : '' ?>">Equipos</a>
            <a href="<?= e(url($baseSlug . '/campeones')) ?>" class="<?= $activeTab === 'campeones' ? 'is-active' : '' ?>">Campeones</a>
            <a href="<?= e(url($baseSlug . '/formato')) ?>" class="<?= $activeTab === 'formato' ? 'is-active' : '' ?>">Formato y reglas</a>
        </nav>
    </div>
</section>
