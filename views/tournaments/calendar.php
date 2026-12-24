<?php
declare(strict_types=1);
include __DIR__ . '/_tabs.php';

$availableMonths = [];
foreach ($scheduledGames as $g) {
    $availableMonths[$g['month']] = format_month_label($g['month']);
}
ksort($availableMonths);
?>
<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <div class="panel">
                <div class="section-head">
                    <div>
                        <h2>Calendario de juegos — <?= e($tournament['short_name']) ?></h2>
                        <p class="muted">Filtra los próximos partidos por equipo o por mes. Todos los horarios están en hora local del Caribe (AST).</p>
                    </div>
                </div>

                <!-- Filtros SSR + instantáneos en JS (SEO-friendly, sin AJAX bloqueante) -->
                <form class="calendar-filters" action="<?= e(url('/torneos/' . $tournament['slug'] . '/calendario')) ?>" method="get" data-calendar-filter>
                    <div>
                        <label for="cal-team">Equipo</label>
                        <select id="cal-team" name="equipo" data-cal-team>
                            <option value="">Todos los equipos</option>
                            <?php foreach ($tournamentTeams as $tm): ?>
                                <option value="<?= e($tm['slug']) ?>" <?= $filterTeam === $tm['slug'] ? 'selected' : '' ?>>
                                    <?= e($tm['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="cal-month">Mes</label>
                        <select id="cal-month" name="mes" data-cal-month>
                            <option value="">Todos los meses</option>
                            <?php foreach ($availableMonths as $ym => $label): ?>
                                <option value="<?= e($ym) ?>" <?= $filterMonth === $ym ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="calendar-filters__btn">
                        <button class="btn btn--primary btn--full" type="submit">Filtrar</button>
                    </div>
                </form>

                <?php if (!empty($scheduledGames)): ?>
                    <div class="table-wrap">
                        <table class="data-table calendar-table" data-calendar-table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Visitante</th>
                                    <th>Casa</th>
                                    <th>Estadio / Sede</th>
                                    <th class="num">Detalle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $shown = 0;
                                foreach ($scheduledGames as $g):
                                    $away = $teams[$g['away']] ?? null;
                                    $home = $teams[$g['home']] ?? null;
                                    if (!$away || !$home) continue;

                                    $matchTeam  = ($filterTeam === '' || $g['away'] === $filterTeam || $g['home'] === $filterTeam);
                                    $matchMonth = ($filterMonth === '' || $g['month'] === $filterMonth);
                                    $visible    = $matchTeam && $matchMonth;
                                    if ($visible) $shown++;
                                ?>
                                    <tr class="<?= $visible ? '' : 'is-hidden' ?>"
                                        data-cal-row
                                        data-away="<?= e($g['away']) ?>"
                                        data-home="<?= e($g['home']) ?>"
                                        data-month="<?= e($g['month']) ?>">
                                        <td><strong><?= e(format_es_date($g['date'])) ?></strong></td>
                                        <td><?= e($g['time']) ?></td>
                                        <td>
                                            <a class="standings-team" href="<?= e(url('/equipos/' . $away['slug'])) ?>">
                                                <span class="team-dot" style="background: <?= e($away['color']) ?>"></span>
                                                <?= e($away['short_name']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <a class="standings-team" href="<?= e(url('/equipos/' . $home['slug'])) ?>">
                                                <span class="team-dot" style="background: <?= e($home['color']) ?>"></span>
                                                <?= e($home['short_name']) ?>
                                            </a>
                                        </td>
                                        <td class="muted"><?= e($g['venue_label']) ?></td>
                                        <td class="num"><a class="text-link" href="<?= e(url('/partidos/' . $g['id'])) ?>">Previa →</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="muted empty-cal-msg <?= $shown > 0 ? 'is-hidden' : '' ?>" data-cal-empty>
                        No hay partidos programados que coincidan con el filtro seleccionado.
                    </p>
                <?php else: ?>
                    <p class="muted">No hay juegos programados actualmente para <?= e($tournament['short_name']) ?>. Consulta los <a href="<?= e(url('/torneos/' . $tournament['slug'] . '/resultados')) ?>">resultados anteriores</a> o la <a href="<?= e(url('/torneos/' . $tournament['slug'] . '/posiciones')) ?>">tabla de posiciones</a>.</p>
                <?php endif; ?>
            </div>
        </div>

        <aside class="sidebar">
            <?php render_mini_standings($tournament['slug'], 0, 'Posiciones ' . $tournament['short_name']); ?>
            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
