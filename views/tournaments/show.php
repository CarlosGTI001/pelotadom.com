<?php
declare(strict_types=1);
include __DIR__ . '/_tabs.php';
?>
<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <article class="prose-card">
                <h2>Historia y relevancia de <?= e($tournament['short_name']) ?></h2>
                <?php foreach ($tournament['history'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            </article>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <div class="section-block">
                <div class="section-head">
                    <h2>Equipos destacados en <?= e($tournament['short_name']) ?></h2>
                    <a class="text-link" href="<?= e(url('/torneos/' . $tournament['slug'] . '/equipos')) ?>">Ver todos (<?= count($tournamentTeams) ?>) →</a>
                </div>
                <div class="card-grid card-grid--2">
                    <?php foreach (array_slice($tournamentTeams, 0, 6) as $team): ?>
                        <article class="card team-card team-card--compact">
                            <div class="team-card__top">
                                <span class="team-crest" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                                <div>
                                    <h3><a href="<?= e(url('/equipos/' . $team['slug'])) ?>"><?= e($team['name']) ?></a></h3>
                                    <p class="muted"><?= e($team['city']) ?> · <?= (int) ($team['titles'][$tournament['slug']] ?? 0) ?> título(s) en este torneo</p>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="section-block">
                <div class="section-head">
                    <h2>Resumen del formato</h2>
                    <a class="text-link" href="<?= e(url('/torneos/' . $tournament['slug'] . '/formato')) ?>">Ver reglas detalladas →</a>
                </div>
                <div class="phase-list">
                    <?php foreach ($tournament['format_phases'] as $phase): ?>
                        <div class="phase-item">
                            <div class="phase-item__head">
                                <h3><?= e($phase['name']) ?></h3>
                                <span class="badge"><?= e($phase['games']) ?></span>
                            </div>
                            <p><?= e($phase['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="section-block">
                <h2>Preguntas frecuentes sobre <?= e($tournament['short_name']) ?></h2>
                <div class="faq-list">
                    <?php foreach ($tournament['faqs'] as $faq): ?>
                        <details class="faq-item">
                            <summary><?= e($faq['q']) ?></summary>
                            <p><?= e($faq['a']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside class="sidebar">
            <div class="panel">
                <h3>Ficha rápida</h3>
                <dl class="meta-list">
                    <div><dt>Organizador</dt><dd><?= e($tournament['organizer']) ?></dd></div>
                    <div><dt>Primera edición</dt><dd><?= e((string) $tournament['founded']) ?></dd></div>
                    <div><dt>Máximo ganador</dt><dd><?= e($tournament['most_titles']) ?></dd></div>
                    <div><dt>Campeón vigente</dt><dd><?= e($tournament['current_champion']) ?></dd></div>
                </dl>
            </div>

            <div class="panel">
                <h3>Líderes en títulos</h3>
                <table class="data-table">
                    <thead>
                        <tr><th>Equipo</th><th class="num">Títulos</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($tournament['titles_table'], 0, 6) as $row): ?>
                            <tr>
                                <td><a href="<?= e(url('/equipos/' . $row['slug'])) ?>"><?= e($row['team']) ?></a></td>
                                <td class="num"><strong><?= (int) $row['titles'] ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="panel__actions">
                    <a class="btn btn--secondary btn--full" href="<?= e(url('/torneos/' . $tournament['slug'] . '/campeones')) ?>">Ver tabla completa</a>
                </div>
            </div>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
