<?php
declare(strict_types=1);
/**
 * Tarjeta de partido estilo pizarra deportiva (inspirada en portales de béisbol invernal).
 * Variables: $game, $teams, $tournaments
 */
$awayTeam = $teams[$game['away']] ?? null;
$homeTeam = $teams[$game['home']] ?? null;
if (!$awayTeam || !$homeTeam) {
    return;
}

$isFinal = ($game['status'] === 'final');
$isLive  = ($game['status'] === 'live');
$awayWon = $isFinal && ($game['away_score'] > $game['home_score']);
$homeWon = $isFinal && ($game['home_score'] > $game['away_score']);
$gameUrl = url('/partidos/' . $game['id']);
?>
<article class="game-card game-card--<?= e($game['status']) ?>">
    <div class="game-card__head">
        <span class="game-status game-status--<?= e($game['status']) ?>">
            <?php if ($isLive): ?>
                <span class="live-dot" aria-hidden="true"></span> EN VIVO · <?= e($game['inning_text']) ?>
            <?php elseif ($isFinal): ?>
                FINAL · <?= e(format_es_date($game['date'])) ?>
            <?php else: ?>
                <?= e(format_es_date($game['date'])) ?> · <?= e($game['time']) ?>
            <?php endif; ?>
        </span>
        <span class="game-card__round"><?= e($game['round']) ?></span>
    </div>

    <a class="game-card__body" href="<?= e($gameUrl) ?>">
        <div class="game-card__cols">
            <span class="game-card__col-team">Equipo</span>
            <?php if ($isFinal || $isLive): ?>
                <span class="game-card__col-num">C</span>
                <span class="game-card__col-num">H</span>
                <span class="game-card__col-num">E</span>
            <?php else: ?>
                <span class="game-card__col-num">Sede / Rol</span>
            <?php endif; ?>
        </div>

        <div class="game-card__team-row <?= $awayWon ? 'is-winner' : '' ?>">
            <div class="game-card__team">
                <span class="team-badge" style="background: <?= e($awayTeam['color']) ?>"><?= e($awayTeam['abbr']) ?></span>
                <span class="game-card__team-name"><?= e($awayTeam['short_name']) ?></span>
            </div>
            <?php if ($isFinal || $isLive): ?>
                <span class="game-card__score"><?= (int) $game['away_score'] ?></span>
                <span class="game-card__stat"><?= (int) $game['away_hits'] ?></span>
                <span class="game-card__stat"><?= (int) $game['away_errors'] ?></span>
            <?php else: ?>
                <span class="game-card__role">Visitante</span>
            <?php endif; ?>
        </div>

        <div class="game-card__team-row <?= $homeWon ? 'is-winner' : '' ?>">
            <div class="game-card__team">
                <span class="team-badge" style="background: <?= e($homeTeam['color']) ?>"><?= e($homeTeam['abbr']) ?></span>
                <span class="game-card__team-name"><?= e($homeTeam['short_name']) ?></span>
            </div>
            <?php if ($isFinal || $isLive): ?>
                <span class="game-card__score"><?= (int) $game['home_score'] ?></span>
                <span class="game-card__stat"><?= (int) $game['home_hits'] ?></span>
                <span class="game-card__stat"><?= (int) $game['home_errors'] ?></span>
            <?php else: ?>
                <span class="game-card__role">Casa</span>
            <?php endif; ?>
        </div>
    </a>

    <div class="game-card__foot">
        <?php if ($isFinal && !empty($game['winning_pitcher'])): ?>
            <div class="game-card__pitchers">
                <span><strong>G:</strong> <?= e($game['winning_pitcher']) ?></span>
                <?php if (!empty($game['losing_pitcher'])): ?>
                    <span><strong>P:</strong> <?= e($game['losing_pitcher']) ?></span>
                <?php endif; ?>
                <?php if (!empty($game['saving_pitcher'])): ?>
                    <span><strong>S:</strong> <?= e($game['saving_pitcher']) ?></span>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="game-card__venue"><?= e($game['venue_label']) ?></div>
        <?php endif; ?>
        <a class="game-card__cta" href="<?= e($gameUrl) ?>">
            <?= $isFinal ? 'Pizarra y jugadas →' : 'Previa →' ?>
        </a>
    </div>
</article>
