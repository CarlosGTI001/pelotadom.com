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
            <?php if (!empty($upcomingGames)): ?>
                <div class="games-block">
                    <div class="games-block__head">
                        <h2>Próximos juegos — <?= e($tournament['short_name']) ?></h2>
                        <a class="text-link" href="<?= e(url('/torneos/' . $tournament['slug'] . '/calendario')) ?>">Ver calendario completo →</a>
                    </div>
                    <div class="games-grid">
                        <?php foreach (array_slice($upcomingGames, 0, 4) as $g): ?>
                            <?php render_game_card($g); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($recentGames)): ?>
                <div class="games-block">
                    <div class="games-block__head">
                        <h2>Resultados anteriores</h2>
                        <a class="text-link" href="<?= e(url('/torneos/' . $tournament['slug'] . '/resultados')) ?>">Ver todos los resultados →</a>
                    </div>
                    <div class="games-grid">
                        <?php foreach (array_slice($recentGames, 0, 4) as $g): ?>
                            <?php render_game_card($g); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <article class="prose-card">
                <h2>Historia y relevancia de <?= e($tournament['short_name']) ?></h2>
                <?php foreach ($tournament['history'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            </article>

            <div class="section-block">
                <div class="section-head">
                    <h2>Equipos participantes</h2>
                    <a class="text-link" href="<?= e(url('/torneos/' . $tournament['slug'] . '/equipos')) ?>">Ver todos (<?= count($tournamentTeams) ?>) →</a>
                </div>
                <div class="card-grid card-grid--2">
                    <?php foreach (array_slice($tournamentTeams, 0, 6) as $team): ?>
                        <article class="card team-card team-card--compact">
                            <div class="team-card__top">
                                <span class="team-crest" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                                <div>
                                    <h3><a href="<?= e(url('/equipos/' . $team['slug'])) ?>"><?= e($team['name']) ?></a></h3>
                                    <p class="muted"><?= e($team['city']) ?> · <?= (int) ($team['titles'][$tournament['slug']] ?? 0) ?> título(s)</p>
                                </div>
                            </div>
                        </article>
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
            <?php render_mini_standings($tournament['slug'], 0, 'Tabla de Posiciones'); ?>
            <?php if ($tournament['slug'] === 'lidom'): ?>
                <?php render_mini_standings('lidom', 1, 'Serie Regular 2026-27 (Final)'); ?>
            <?php endif; ?>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>

            <div class="panel">
                <h3>Líderes históricos en títulos</h3>
                <table class="data-table data-table--compact">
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
                    <a class="btn btn--secondary btn--full" href="<?= e(url('/torneos/' . $tournament['slug'] . '/campeones')) ?>">Ver palmarés completo</a>
                </div>
            </div>
        </aside>
    </div>
</section>
