<?php
declare(strict_types=1);
$isFinal = ($game['status'] === 'final');
$isLive  = ($game['status'] === 'live');
?>
<section class="page-hero page-hero--compact" style="--accent: <?= e($tournament['accent']) ?>">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>

        <?php if (!empty($siblingGames)): ?>
            <div class="sibling-bar" aria-label="Otros partidos de la jornada">
                <span class="sibling-bar__label">Misma jornada:</span>
                <?php foreach ($siblingGames as $sib): ?>
                    <?php
                    $sAway = $teams[$sib['away']] ?? null;
                    $sHome = $teams[$sib['home']] ?? null;
                    if (!$sAway || !$sHome) continue;
                    ?>
                    <a class="sibling-pill" href="<?= e(url('/partidos/' . $sib['id'])) ?>">
                        <span><?= e($sAway['abbr']) ?> <?= $sib['away_score'] !== null ? (int) $sib['away_score'] : '' ?></span>
                        <small>@</small>
                        <span><?= e($sHome['abbr']) ?> <?= $sib['home_score'] !== null ? (int) $sib['home_score'] : '' ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="game-hero">
            <div class="game-hero__team">
                <span class="team-crest team-crest--lg" style="background: <?= e($awayTeam['color']) ?>"><?= e($awayTeam['abbr']) ?></span>
                <div>
                    <small>Visitante</small>
                    <a href="<?= e(url('/equipos/' . $awayTeam['slug'])) ?>"><?= e($awayTeam['name']) ?></a>
                </div>
                <?php if ($isFinal || $isLive): ?>
                    <strong class="game-hero__score"><?= (int) $game['away_score'] ?></strong>
                <?php endif; ?>
            </div>

            <div class="game-hero__center">
                <span class="game-status game-status--<?= e($game['status']) ?>"><?= e($game['status_label']) ?></span>
                <h1><?= e($awayTeam['short_name']) ?> vs <?= e($homeTeam['short_name']) ?></h1>
                <p><?= e($tournament['short_name']) ?> · <?= e($game['round']) ?></p>
                <p class="game-hero__meta"><?= e(format_es_date($game['date'])) ?> · <?= e($game['time']) ?></p>
            </div>

            <div class="game-hero__team game-hero__team--right">
                <?php if ($isFinal || $isLive): ?>
                    <strong class="game-hero__score"><?= (int) $game['home_score'] ?></strong>
                <?php endif; ?>
                <div>
                    <small>Casa</small>
                    <a href="<?= e(url('/equipos/' . $homeTeam['slug'])) ?>"><?= e($homeTeam['name']) ?></a>
                </div>
                <span class="team-crest team-crest--lg" style="background: <?= e($homeTeam['color']) ?>"><?= e($homeTeam['abbr']) ?></span>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <!-- Pizarra por Entradas (Line Score) -->
            <div class="panel">
                <h2>Pizarra por entradas (Line Score)</h2>
                <?php if (!empty($game['innings'])): ?>
                    <div class="table-wrap">
                        <table class="data-table linescore-table">
                            <thead>
                                <tr>
                                    <th>Equipo</th>
                                    <?php foreach ($game['innings'] as $inn): ?>
                                        <th class="num"><?= (int) $inn['num'] ?></th>
                                    <?php endforeach; ?>
                                    <th class="num linescore-total">C</th>
                                    <th class="num linescore-total">H</th>
                                    <th class="num linescore-total">E</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <a class="standings-team" href="<?= e(url('/equipos/' . $awayTeam['slug'])) ?>">
                                            <span class="team-dot" style="background: <?= e($awayTeam['color']) ?>"></span>
                                            <strong><?= e($awayTeam['short_name']) ?></strong>
                                        </a>
                                    </td>
                                    <?php foreach ($game['innings'] as $inn): ?>
                                        <td class="num"><?= (int) $inn['away'] ?></td>
                                    <?php endforeach; ?>
                                    <td class="num linescore-total"><strong><?= (int) $game['away_score'] ?></strong></td>
                                    <td class="num linescore-total"><?= (int) $game['away_hits'] ?></td>
                                    <td class="num linescore-total"><?= (int) $game['away_errors'] ?></td>
                                </tr>
                                <tr>
                                    <td>
                                        <a class="standings-team" href="<?= e(url('/equipos/' . $homeTeam['slug'])) ?>">
                                            <span class="team-dot" style="background: <?= e($homeTeam['color']) ?>"></span>
                                            <strong><?= e($homeTeam['short_name']) ?></strong>
                                        </a>
                                    </td>
                                    <?php foreach ($game['innings'] as $inn): ?>
                                        <td class="num"><?= (int) $inn['home'] ?></td>
                                    <?php endforeach; ?>
                                    <td class="num linescore-total"><strong><?= (int) $game['home_score'] ?></strong></td>
                                    <td class="num linescore-total"><?= (int) $game['home_hits'] ?></td>
                                    <td class="num linescore-total"><?= (int) $game['home_errors'] ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted">Este partido está programado para el <strong><?= e(format_es_date($game['date'])) ?> a las <?= e($game['time']) ?></strong>. La pizarra por entradas se habilitará al iniciar el encuentro.</p>
                <?php endif; ?>

                <div class="pitcher-strip">
                    <?php if ($isFinal): ?>
                        <div><small>Ganador</small><strong><?= e($game['winning_pitcher'] ?: '—') ?></strong></div>
                        <div><small>Perdedor</small><strong><?= e($game['losing_pitcher'] ?: '—') ?></strong></div>
                        <div><small>Salvamento</small><strong><?= e($game['saving_pitcher'] ?: '—') ?></strong></div>
                    <?php else: ?>
                        <div><small>Abridor <?= e($awayTeam['short_name']) ?></small><strong><?= e($game['probable_away'] ?: 'Por anunciar') ?></strong></div>
                        <div><small>Abridor <?= e($homeTeam['short_name']) ?></small><strong><?= e($game['probable_home'] ?: 'Por anunciar') ?></strong></div>
                        <div><small>Estado</small><strong><?= e($game['inning_text']) ?></strong></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <!-- Jugada por Jugada (Play-by-Play) -->
            <div class="panel">
                <h2>Resumen y jugada por jugada</h2>
                <?php if (!empty($game['last_play'])): ?>
                    <div class="highlight-play">
                        <span class="badge">Destacado</span>
                        <p><?= e($game['last_play']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($game['play_by_play'])): ?>
                    <div class="pbp-list">
                        <?php foreach ($game['play_by_play'] as $group): ?>
                            <div class="pbp-group">
                                <div class="pbp-group__head"><?= e($group['inning']) ?></div>
                                <ul>
                                    <?php foreach ($group['plays'] as $play): ?>
                                        <li class="<?= !empty($play['scored']) ? 'is-scored' : '' ?>">
                                            <?= e($play['text']) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="muted">Las incidencias jugada a jugada se mostrarán aquí una vez arranque el partido.</p>
                <?php endif; ?>
            </div>

            <!-- Comparación rápida entre los dos equipos -->
            <div class="panel">
                <div class="section-head">
                    <h2>Frente a frente histórico</h2>
                    <a class="btn btn--secondary btn--sm" href="<?= e(url('/comparar?a=' . $awayTeam['slug'] . '&b=' . $homeTeam['slug'])) ?>">Comparador completo →</a>
                </div>
                <table class="compare-table">
                    <tbody>
                        <tr>
                            <td class="compare-val"><?= (int) $awayTeam['titles'][$tournament['slug']] ?></td>
                            <th scope="row" class="compare-label">Títulos en <?= e($tournament['short_name']) ?></th>
                            <td class="compare-val compare-val--right"><?= (int) $homeTeam['titles'][$tournament['slug']] ?></td>
                        </tr>
                        <tr>
                            <td class="compare-val"><?= e((string) $awayTeam['founded']) ?></td>
                            <th scope="row" class="compare-label">Año de fundación</th>
                            <td class="compare-val compare-val--right"><?= e((string) $homeTeam['founded']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="sidebar">
            <div class="panel">
                <h3>Información del partido</h3>
                <dl class="meta-list">
                    <div><dt>Torneo</dt><dd><a href="<?= e(url('/torneos/' . $tournament['slug'])) ?>"><?= e($tournament['short_name']) ?></a></dd></div>
                    <div><dt>Etapa</dt><dd><?= e($game['round']) ?></dd></div>
                    <div><dt>Fecha</dt><dd><?= e(format_es_date($game['date'])) ?></dd></div>
                    <div><dt>Hora</dt><dd><?= e($game['time']) ?></dd></div>
                    <div>
                        <dt>Estadio</dt>
                        <dd>
                            <?php if ($stadium): ?>
                                <a href="<?= e(url('/estadios/' . $stadium['slug'])) ?>"><?= e($stadium['name']) ?></a>
                            <?php else: ?>
                                <?= e($game['venue_label']) ?>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
                <div class="panel__actions">
                    <a class="btn btn--secondary btn--full" href="<?= e(url('/torneos/' . $tournament['slug'] . '/calendario')) ?>">Ver calendario completo</a>
                </div>
            </div>

            <?php render_mini_standings($tournament['slug'], 0, 'Posiciones ' . $tournament['short_name']); ?>
            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
