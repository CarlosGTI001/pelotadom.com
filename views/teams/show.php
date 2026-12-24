<?php
declare(strict_types=1);
$totalTitles = get_total_titles($team);
?>
<section class="page-hero page-hero--compact team-hero" style="--accent: <?= e($team['color']) ?>">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>

        <div class="team-hero__layout">
            <div class="team-hero__identity">
                <span class="team-crest team-crest--xl" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                <div>
                    <span class="badge badge--light"><?= $team['type'] === 'club' ? 'Franquicia Profesional' : 'Selección / Delegación' ?></span>
                    <h1><?= e($team['name']) ?></h1>
                    <p class="team-hero__sub"><?= e($team['nickname']) ?> · <?= e($team['city']) ?>, <?= e($team['country']) ?></p>
                    <p class="page-hero__lead"><?= e($team['summary']) ?></p>
                </div>
            </div>

            <dl class="kpi-strip">
                <div><dt>Fundación</dt><dd><?= e((string) $team['founded']) ?></dd></div>
                <div><dt>Títulos totales</dt><dd><?= $totalTitles ?></dd></div>
                <?php if ($standingSnapshot): ?>
                    <div>
                        <dt>Posición actual</dt>
                        <dd>#<?= (int) $standingSnapshot['position'] ?> (<?= (int) $standingSnapshot['row']['w'] ?>-<?= (int) $standingSnapshot['row']['l'] ?>)</dd>
                    </div>
                <?php else: ?>
                    <div><dt>Último gran logro</dt><dd><?= e($team['last_title']) ?></dd></div>
                <?php endif; ?>
            </dl>
        </div>

        <div class="team-hero__actions">
            <?php foreach ($team['tournaments'] as $tSlug): ?>
                <?php if (isset($tournaments[$tSlug])): ?>
                    <a class="pill pill--link" href="<?= e(url('/torneos/' . $tSlug . '/posiciones')) ?>">
                        Posiciones <?= e($tournaments[$tSlug]['short_name']) ?>
                    </a>
                    <a class="pill pill--link" href="<?= e(url('/torneos/' . $tSlug . '/calendario?equipo=' . $team['slug'])) ?>">
                        Calendario <?= e($tournaments[$tSlug]['short_name']) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php
            $defaultRival = $team['rivalries'][0]['slug'] ?? ($team['slug'] === 'tigres-del-licey' ? 'aguilas-cibaenas' : 'tigres-del-licey');
            ?>
            <a class="pill pill--accent-solid" href="<?= e(url('/comparar?a=' . $team['slug'] . '&b=' . $defaultRival)) ?>">
                Comparar con otro equipo →
            </a>
        </div>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <!-- Próximos juegos y últimos resultados del equipo -->
            <?php if (!empty($teamUpcoming) || !empty($teamResults)): ?>
                <div class="games-block">
                    <div class="games-block__head">
                        <h2>Juegos de <?= e($team['short_name']) ?></h2>
                        <a class="text-link" href="<?= e(url('/torneos/' . ($team['tournaments'][0] ?? 'lidom') . '/calendario?equipo=' . $team['slug'])) ?>">Ver calendario →</a>
                    </div>
                    <div class="games-grid">
                        <?php foreach (array_slice($teamUpcoming, 0, 2) as $g): ?>
                            <?php render_game_card($g); ?>
                        <?php endforeach; ?>
                        <?php foreach (array_slice($teamResults, 0, 2) as $g): ?>
                            <?php render_game_card($g); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Roster destacado (tabla clásica estilo portal invernal) -->
            <?php if (!empty($teamRoster)): ?>
                <div class="panel">
                    <div class="section-head">
                        <div>
                            <h2>Roster destacado — <?= e($team['name']) ?></h2>
                            <p class="muted">Núcleo de jugadores clave de la franquicia en la temporada 2026-27.</p>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Posición</th>
                                    <th class="num">Batea / Lanza</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($teamRoster as $player): ?>
                                    <tr>
                                        <td><span class="pill"><?= e($player['num']) ?></span></td>
                                        <td><strong><?= e($player['name']) ?></strong></td>
                                        <td><?= e($player['pos']) ?></td>
                                        <td class="num"><?= e($player['bt']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <article class="prose-card">
                <h2>Historia de <?= e($team['name']) ?></h2>
                <?php foreach ($team['history'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            </article>

            <div class="panel">
                <h2>Palmarés y títulos por torneo</h2>
                <div class="titles-grid">
                    <?php if ($team['type'] === 'club'): ?>
                        <div class="title-box">
                            <span class="title-box__num"><?= (int) $team['titles']['lidom'] ?></span>
                            <span class="title-box__label">Campeonatos LIDOM</span>
                        </div>
                    <?php endif; ?>
                    <div class="title-box">
                        <span class="title-box__num"><?= (int) $team['titles']['serie-del-caribe'] ?></span>
                        <span class="title-box__label">Series del Caribe</span>
                    </div>
                    <?php if ($team['type'] === 'national'): ?>
                        <div class="title-box">
                            <span class="title-box__num"><?= (int) $team['titles']['clasico-mundial'] ?></span>
                            <span class="title-box__label">Clásico Mundial</span>
                        </div>
                    <?php endif; ?>
                </div>

                <ul class="styled-list">
                    <?php foreach ($team['championship_years'] as $line): ?>
                        <li><?= e($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <div class="panel">
                <h2>Jugadores emblemáticos y leyendas</h2>
                <p class="muted">Algunas de las figuras más influyentes que han defendido la camiseta de <?= e($team['name']) ?>:</p>
                <div class="chip-grid">
                    <?php foreach ($team['legends'] as $legend): ?>
                        <span class="legend-chip"><?= e($legend) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (!empty($team['rivalries'])): ?>
                <div class="panel">
                    <h2>Rivalidades históricas</h2>
                    <div class="rivalry-list">
                        <?php foreach ($team['rivalries'] as $riv): ?>
                            <div class="rivalry-item">
                                <div>
                                    <h3>
                                        <?php if (isset($teams[$riv['slug']])): ?>
                                            <a href="<?= e(url('/equipos/' . $riv['slug'])) ?>"><?= e($riv['name']) ?></a>
                                        <?php else: ?>
                                            <?= e($riv['name']) ?>
                                        <?php endif; ?>
                                    </h3>
                                    <p><?= e($riv['note']) ?></p>
                                </div>
                                <?php if (isset($teams[$riv['slug']])): ?>
                                    <a class="btn btn--secondary btn--sm" href="<?= e(url('/comparar?a=' . $team['slug'] . '&b=' . $riv['slug'])) ?>">
                                        Comparar
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($team['faqs'])): ?>
                <div class="section-block">
                    <h2>Preguntas frecuentes sobre <?= e($team['name']) ?></h2>
                    <div class="faq-list">
                        <?php foreach ($team['faqs'] as $faq): ?>
                            <details class="faq-item">
                                <summary><?= e($faq['q']) ?></summary>
                                <p><?= e($faq['a']) ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <aside class="sidebar">
            <?php
            $primaryTournament = $team['tournaments'][0] ?? 'lidom';
            render_mini_standings($primaryTournament, 0, 'Posiciones ' . ($tournaments[$primaryTournament]['short_name'] ?? ''));
            ?>

            <div class="panel">
                <h3>Ficha técnica</h3>
                <dl class="meta-list">
                    <div><dt>Nombre oficial</dt><dd><?= e($team['name']) ?></dd></div>
                    <div><dt>Apodo</dt><dd><?= e($team['nickname']) ?></dd></div>
                    <div><dt>Ciudad / Sede</dt><dd><?= e($team['city']) ?></dd></div>
                    <div><dt>País</dt><dd><?= e($team['country']) ?></dd></div>
                    <div><dt>Año de fundación</dt><dd><?= e((string) $team['founded']) ?></dd></div>
                    <?php if ($stadium !== null): ?>
                        <div>
                            <dt>Estadio sede</dt>
                            <dd><a href="<?= e(url('/estadios/' . $stadium['slug'])) ?>"><?= e($stadium['name']) ?></a></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </div>

            <?php if ($stadium !== null): ?>
                <div class="panel">
                    <span class="eyebrow">Estadio oficial</span>
                    <h3><?= e($stadium['name']) ?></h3>
                    <p class="muted"><?= e($stadium['city']) ?> · <?= e($stadium['capacity']) ?></p>
                    <p><?= e($stadium['summary']) ?></p>
                    <div class="panel__actions">
                        <a class="btn btn--secondary btn--full" href="<?= e(url('/estadios/' . $stadium['slug'])) ?>">Ver guía del estadio</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>

            <div class="panel">
                <h3>Explorar otros equipos</h3>
                <ul class="link-stack">
                    <?php
                    $related = get_teams_by_tournament($primaryTournament);
                    $shownRel = 0;
                    foreach ($related as $rel):
                        if ($rel['slug'] === $team['slug']) continue;
                        if (++$shownRel > 6) break;
                    ?>
                        <li>
                            <a href="<?= e(url('/equipos/' . $rel['slug'])) ?>">
                                <span class="team-dot" style="background: <?= e($rel['color']) ?>"></span>
                                <?= e($rel['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</section>
