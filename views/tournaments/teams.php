<?php
declare(strict_types=1);
include __DIR__ . '/_tabs.php';
?>
<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Equipos participantes en <?= e($tournament['short_name']) ?></h2>
                <p class="muted">Ordenados por títulos históricos en esta competencia. Haz clic en cualquier equipo para ver su historia, estadio y palmarés.</p>
            </div>
            <a class="btn btn--secondary" href="<?= e(url('/comparar')) ?>">Comparar dos equipos</a>
        </div>

        <div class="card-grid card-grid--3">
            <?php foreach ($tournamentTeams as $team): ?>
                <?php $titlesHere = (int) ($team['titles'][$tournament['slug']] ?? 0); ?>
                <article class="card team-card">
                    <div class="team-card__top">
                        <span class="team-crest" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                        <div>
                            <h3><a href="<?= e(url('/equipos/' . $team['slug'])) ?>"><?= e($team['name']) ?></a></h3>
                            <p class="muted"><?= e($team['country']) ?> · <?= e($team['city']) ?></p>
                        </div>
                    </div>
                    <p class="team-card__summary"><?= e($team['summary']) ?></p>
                    <div class="team-card__stats">
                        <span><strong><?= $titlesHere ?></strong> títulos aquí</span>
                        <span>Fundado <strong><?= e((string) $team['founded']) ?></strong></span>
                        <a class="text-link" href="<?= e(url('/equipos/' . $team['slug'])) ?>">Ficha →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
