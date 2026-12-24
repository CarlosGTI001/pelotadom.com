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
            <?php if (!empty($standingData['rounds'])): ?>
                <?php foreach ($standingData['rounds'] as $rIdx => $round): ?>
                    <div class="panel">
                        <div class="section-head">
                            <div>
                                <h2><?= e($round['title']) ?></h2>
                                <p class="muted"><?= e($round['subtitle']) ?></p>
                            </div>
                            <span class="badge">Actualizado: <?= e(format_es_date($standingData['updated_at'])) ?></span>
                        </div>

                        <div class="table-wrap">
                            <table class="data-table standings-full">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Equipo</th>
                                        <th class="num">JJ</th>
                                        <th class="num">G</th>
                                        <th class="num">P</th>
                                        <th class="num">PCT</th>
                                        <th class="num">DIF</th>
                                        <th class="num">CASA</th>
                                        <th class="num">RUTA</th>
                                        <th class="num">RACHA</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($round['rows'] as $idx => $row): ?>
                                        <?php $tm = $teams[$row['team']] ?? null; ?>
                                        <?php if (!$tm) continue; ?>
                                        <tr class="<?= ($row['status'] === 'Eliminado') ? 'is-eliminated' : '' ?>">
                                            <td><strong><?= $idx + 1 ?></strong></td>
                                            <td>
                                                <a class="standings-team" href="<?= e(url('/equipos/' . $tm['slug'])) ?>">
                                                    <span class="team-dot" style="background: <?= e($tm['color']) ?>"></span>
                                                    <strong><?= e($tm['name']) ?></strong>
                                                </a>
                                            </td>
                                            <td class="num"><?= (int) ($row['w'] + $row['l']) ?></td>
                                            <td class="num"><strong><?= (int) $row['w'] ?></strong></td>
                                            <td class="num"><?= (int) $row['l'] ?></td>
                                            <td class="num"><?= e($row['pct']) ?></td>
                                            <td class="num"><?= e($row['gb']) ?></td>
                                            <td class="num"><?= e($row['home']) ?></td>
                                            <td class="num"><?= e($row['away']) ?></td>
                                            <td class="num"><?= e($row['streak']) ?></td>
                                            <td>
                                                <span class="status-tag status-tag--<?= strtolower(preg_replace('/[^a-z]/i', '', $row['status'])) ?>">
                                                    <?= e($row['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php if ($rIdx === 0): ?>
                        <?php render_ad_slot('in_article_1', 'in-article'); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="panel">
                    <h2>Tabla de Posiciones</h2>
                    <p class="muted">No hay tabla de posiciones cargada para esta temporada todavía.</p>
                </div>
            <?php endif; ?>

            <article class="prose-card">
                <h2>Cómo funciona la clasificación en <?= e($tournament['short_name']) ?></h2>
                <p><?= e($tournament['format_intro']) ?></p>
                <ul class="styled-list">
                    <?php foreach ($tournament['tiebreakers'] as $rule): ?>
                        <li><?= e($rule) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>

        <aside class="sidebar">
            <div class="panel">
                <h3>Accesos del torneo</h3>
                <ul class="link-stack">
                    <li><a href="<?= e(url('/torneos/' . $tournament['slug'] . '/calendario')) ?>">Calendario de partidos →</a></li>
                    <li><a href="<?= e(url('/torneos/' . $tournament['slug'] . '/resultados')) ?>">Resultados anteriores →</a></li>
                    <li><a href="<?= e(url('/torneos/' . $tournament['slug'] . '/campeones')) ?>">Campeones históricos →</a></li>
                    <li><a href="<?= e(url('/torneos/' . $tournament['slug'] . '/equipos')) ?>">Fichas de equipos →</a></li>
                </ul>
            </div>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
