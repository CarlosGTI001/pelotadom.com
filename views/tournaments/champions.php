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
            <div class="panel">
                <h2>Tabla histórica de títulos — <?= e($tournament['short_name']) ?></h2>
                <p class="muted">Clasificación acumulada de campeonatos desde <?= e((string) $tournament['founded']) ?> hasta la edición más reciente.</p>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Equipo / País</th>
                                <th class="num">Campeonatos</th>
                                <th class="num">Último título</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tournament['titles_table'] as $idx => $row): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td><a href="<?= e(url('/equipos/' . $row['slug'])) ?>"><strong><?= e($row['team']) ?></strong></a></td>
                                    <td class="num"><span class="pill"><?= (int) $row['titles'] ?></span></td>
                                    <td class="num"><?= e($row['last_title']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <div class="panel">
                <h2>Campeones recientes de <?= e($tournament['short_name']) ?></h2>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Temporada / Sede</th>
                                <th>Campeón</th>
                                <th>Subcampeón</th>
                                <th class="num">Resultado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tournament['recent_champions'] as $rec): ?>
                                <tr>
                                    <td><strong><?= e($rec['season']) ?></strong></td>
                                    <td><a href="<?= e(url('/equipos/' . $rec['slug'])) ?>"><?= e($rec['champion']) ?></a></td>
                                    <td><?= e($rec['runner_up']) ?></td>
                                    <td class="num"><?= e($rec['series']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <aside class="sidebar">
            <div class="panel">
                <h3>Datos del palmarés</h3>
                <dl class="meta-list">
                    <div><dt>Máximo ganador</dt><dd><?= e($tournament['most_titles']) ?></dd></div>
                    <div><dt>Campeón vigente</dt><dd><?= e($tournament['current_champion']) ?></dd></div>
                    <div><dt>Inicio histórico</dt><dd><?= e((string) $tournament['founded']) ?></dd></div>
                </dl>
                <div class="panel__actions">
                    <a class="btn btn--secondary btn--full" href="<?= e(url('/torneos/' . $tournament['slug'] . '/equipos')) ?>">Explorar equipos</a>
                </div>
            </div>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
