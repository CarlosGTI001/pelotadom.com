<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Directorio completo</span>
        <h1>Equipos y Selecciones</h1>
        <p class="page-hero__lead">Explora las <?= count($teams) ?> fichas de franquicias de la LIDOM y delegaciones de la Serie del Caribe y el Clásico Mundial de Béisbol.</p>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <div class="filter-bar" data-team-filter>
            <div class="filter-tabs" role="tablist" aria-label="Filtrar por torneo">
                <a class="filter-chip <?= $selectedTournament === '' ? 'is-active' : '' ?>"
                   href="<?= e(url('/equipos')) ?>"
                   data-filter-tournament="">Todos (<?= count($teams) ?>)</a>
                <?php foreach ($tournaments as $t): ?>
                    <?php $tCount = count(get_teams_by_tournament($t['slug'])); ?>
                    <a class="filter-chip <?= $selectedTournament === $t['slug'] ? 'is-active' : '' ?>"
                       href="<?= e(url('/equipos?torneo=' . $t['slug'])) ?>"
                       data-filter-tournament="<?= e($t['slug']) ?>">
                        <?= e($t['short_name']) ?> (<?= $tCount ?>)
                    </a>
                <?php endforeach; ?>
            </div>

            <form class="filter-search" action="<?= e(url('/equipos')) ?>" method="get" role="search">
                <?php if ($selectedTournament !== ''): ?>
                    <input type="hidden" name="torneo" value="<?= e($selectedTournament) ?>">
                <?php endif; ?>
                <label class="sr-only" for="team-search-input">Filtrar por nombre o ciudad</label>
                <input id="team-search-input"
                       type="search"
                       name="q"
                       value="<?= e($searchQuery) ?>"
                       placeholder="Filtrar por equipo, país o apodo..."
                       data-team-search>
            </form>
        </div>

        <p class="results-counter muted" data-results-counter>
            Mostrando <strong><?= count($teams) ?></strong> fichas disponibles.
        </p>

        <div class="card-grid card-grid--3" data-team-grid>
            <?php
            $shown = 0;
            foreach ($teams as $team):
                $matchesTournament = ($selectedTournament === '' || in_array($selectedTournament, $team['tournaments'], true));
                $haystack = mb_strtolower($team['name'] . ' ' . $team['city'] . ' ' . $team['country'] . ' ' . $team['nickname']);
                $matchesQuery = ($searchQuery === '' || str_contains($haystack, mb_strtolower($searchQuery)));
                $visible = $matchesTournament && $matchesQuery;
                if ($visible) {
                    $shown++;
                }
            ?>
                <article class="card team-card <?= $visible ? '' : 'is-hidden' ?>"
                         data-team-card
                         data-tournaments="<?= e(implode(',', $team['tournaments'])) ?>"
                         data-search="<?= e($haystack) ?>">
                    <div class="team-card__top">
                        <span class="team-crest" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                        <div>
                            <h2><a href="<?= e(url('/equipos/' . $team['slug'])) ?>"><?= e($team['name']) ?></a></h2>
                            <p class="muted"><?= e($team['country']) ?> · <?= e($team['city']) ?></p>
                        </div>
                    </div>

                    <div class="tag-row">
                        <?php foreach ($team['tournaments'] as $tSlug): ?>
                            <?php if (isset($tournaments[$tSlug])): ?>
                                <span class="mini-tag"><?= e($tournaments[$tSlug]['short_name']) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <p class="team-card__summary"><?= e($team['summary']) ?></p>

                    <div class="team-card__stats">
                        <span><strong><?= get_total_titles($team) ?></strong> títulos totales</span>
                        <span>Desde <strong><?= e((string) $team['founded']) ?></strong></span>
                        <a class="text-link" href="<?= e(url('/equipos/' . $team['slug'])) ?>">Ver ficha →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty-state <?= $shown > 0 ? 'is-hidden' : '' ?>" data-empty-state>
            <h3>No encontramos equipos con ese filtro</h3>
            <p>Prueba con otro nombre o restablece los filtros para ver el directorio completo.</p>
            <a class="btn btn--secondary" href="<?= e(url('/equipos')) ?>">Mostrar todos los equipos</a>
        </div>
    </div>
</section>
