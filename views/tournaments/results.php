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
            <div class="section-head">
                <div>
                    <h2>Resultados anteriores — <?= e($tournament['short_name']) ?></h2>
                    <p class="muted">Haz clic en cualquier marcador para ver la pizarra por entradas, lanzadores de decisión y jugada por jugada.</p>
                </div>
            </div>

            <?php if (!empty($finalGames)): ?>
                <div class="games-grid">
                    <?php foreach ($finalGames as $g): ?>
                        <?php render_game_card($g); ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="panel">
                    <p class="muted">Aún no se registran resultados finalizados para esta edición de <?= e($tournament['short_name']) ?>. Revisa el <a href="<?= e(url('/torneos/' . $tournament['slug'] . '/calendario')) ?>">calendario próximo</a> o el <a href="<?= e(url('/torneos/' . $tournament['slug'] . '/campeones')) ?>">historial de campeones</a>.</p>
                </div>
            <?php endif; ?>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>
        </div>

        <aside class="sidebar">
            <?php render_mini_standings($tournament['slug'], 0, 'Posiciones ' . $tournament['short_name']); ?>
            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
