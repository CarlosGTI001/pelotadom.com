<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Competencias cubiertas</span>
        <h1>Torneos de Béisbol</h1>
        <p class="page-hero__lead">Accede a la ficha completa, lista de equipos, palmarés de campeones y formato de juego de los principales torneos vinculados al béisbol dominicano.</p>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <div class="card-grid card-grid--3">
            <?php foreach ($tournaments as $t): ?>
                <?php $count = count(get_teams_by_tournament($t['slug'])); ?>
                <article class="card tournament-card" style="--accent: <?= e($t['accent']) ?>">
                    <div class="tournament-card__bar"></div>
                    <span class="badge"><?= e($t['badge']) ?></span>
                    <h2><a href="<?= e(url('/torneos/' . $t['slug'])) ?>"><?= e($t['name']) ?></a></h2>
                    <p><?= e($t['summary']) ?></p>

                    <dl class="meta-list">
                        <div><dt>Organizador</dt><dd><?= e($t['organizer']) ?></dd></div>
                        <div><dt>Fundación</dt><dd><?= e((string) $t['founded']) ?></dd></div>
                        <div><dt>Temporada</dt><dd><?= e($t['season_span']) ?></dd></div>
                        <div><dt>Equipos en guía</dt><dd><?= $count ?> fichas disponibles</dd></div>
                        <div><dt>Campeón actual</dt><dd><?= e($t['current_champion']) ?></dd></div>
                    </dl>

                    <div class="card-links">
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/posiciones')) ?>">Posiciones</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/calendario')) ?>">Calendario</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/resultados')) ?>">Resultados</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/equipos')) ?>">Equipos</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/campeones')) ?>">Campeones</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
