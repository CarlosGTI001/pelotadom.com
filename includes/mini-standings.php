<?php
declare(strict_types=1);
/**
 * Widget compacto de tabla de posiciones para barra lateral y resúmenes.
 * Variables: $tournamentSlug, $roundData, $tournamentMeta, $boxTitle, $teams
 */
?>
<div class="standings-box">
    <div class="standings-box__head">
        <h3><?= e($boxTitle) ?></h3>
        <a href="<?= e(url('/torneos/' . $tournamentSlug . '/posiciones')) ?>">Completa →</a>
    </div>
    <div class="table-wrap">
        <table class="data-table data-table--compact">
            <thead>
                <tr>
                    <th>Equipo</th>
                    <th class="num">G</th>
                    <th class="num">P</th>
                    <th class="num">PCT</th>
                    <th class="num">DIF</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roundData['rows'] as $idx => $row): ?>
                    <?php $tm = $teams[$row['team']] ?? null; ?>
                    <?php if (!$tm) continue; ?>
                    <tr class="<?= ($row['status'] === 'Eliminado') ? 'is-eliminated' : '' ?>">
                        <td>
                            <a class="standings-team" href="<?= e(url('/equipos/' . $tm['slug'])) ?>">
                                <span class="team-dot" style="background: <?= e($tm['color']) ?>"></span>
                                <span><?= e($tm['short_name']) ?></span>
                            </a>
                        </td>
                        <td class="num"><strong><?= (int) $row['w'] ?></strong></td>
                        <td class="num"><?= (int) $row['l'] ?></td>
                        <td class="num"><?= e($row['pct']) ?></td>
                        <td class="num"><?= e($row['gb']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
