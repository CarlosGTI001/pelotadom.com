<?php
declare(strict_types=1);
$stadiumA = !empty($teamA['stadium']) && isset($stadiums[$teamA['stadium']]) ? $stadiums[$teamA['stadium']]['short_name'] : 'Sede rotatoria / Nacional';
$stadiumB = !empty($teamB['stadium']) && isset($stadiums[$teamB['stadium']]) ? $stadiums[$teamB['stadium']]['short_name'] : 'Sede rotatoria / Nacional';

$rows = [
    ['label' => 'País / Ciudad',          'a' => $teamA['city'] . ', ' . $teamA['country'], 'b' => $teamB['city'] . ', ' . $teamB['country'], 'num' => false],
    ['label' => 'Año de fundación',       'a' => (string) $teamA['founded'],                'b' => (string) $teamB['founded'],                'num' => false],
    ['label' => 'Títulos LIDOM',          'a' => (int) $teamA['titles']['lidom'],           'b' => (int) $teamB['titles']['lidom'],           'num' => true],
    ['label' => 'Series del Caribe',      'a' => (int) $teamA['titles']['serie-del-caribe'],'b' => (int) $teamB['titles']['serie-del-caribe'],'num' => true],
    ['label' => 'Clásico Mundial (WBC)',  'a' => (int) $teamA['titles']['clasico-mundial'], 'b' => (int) $teamB['titles']['clasico-mundial'], 'num' => true],
    ['label' => 'Total de títulos',       'a' => get_total_titles($teamA),                  'b' => get_total_titles($teamB),                  'num' => true],
    ['label' => 'Último gran logro',      'a' => $teamA['last_title'],                      'b' => $teamB['last_title'],                      'num' => false],
    ['label' => 'Estadio principal',      'a' => $stadiumA,                                 'b' => $stadiumB,                                 'num' => false],
];
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Herramienta interactiva</span>
        <h1>Comparador de Equipos</h1>
        <p class="page-hero__lead">Enfrenta cara a cara dos franquicias de la LIDOM o dos selecciones internacionales para contrastar su historia, títulos y palmarés.</p>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <form class="compare-form panel" action="<?= e(url('/comparar')) ?>" method="get" data-compare-form>
            <div class="compare-form__field">
                <label for="compare-a">Equipo A</label>
                <select id="compare-a" name="a">
                    <?php foreach ($teams as $t): ?>
                        <option value="<?= e($t['slug']) ?>" <?= $t['slug'] === $teamA['slug'] ? 'selected' : '' ?>>
                            <?= e($t['name']) ?> (<?= e($t['country']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="compare-form__vs" aria-hidden="true">VS</div>

            <div class="compare-form__field">
                <label for="compare-b">Equipo B</label>
                <select id="compare-b" name="b">
                    <?php foreach ($teams as $t): ?>
                        <option value="<?= e($t['slug']) ?>" <?= $t['slug'] === $teamB['slug'] ? 'selected' : '' ?>>
                            <?= e($t['name']) ?> (<?= e($t['country']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="compare-form__submit">
                <button class="btn btn--primary btn--full" type="submit">Comparar ahora</button>
            </div>
        </form>

        <div class="compare-presets">
            <span class="muted">Duelos populares:</span>
            <a class="chip-link" href="<?= e(url('/comparar?a=tigres-del-licey&b=aguilas-cibaenas')) ?>">Licey vs Águilas</a>
            <a class="chip-link" href="<?= e(url('/comparar?a=tigres-del-licey&b=leones-del-escogido')) ?>">Licey vs Escogido</a>
            <a class="chip-link" href="<?= e(url('/comparar?a=estrellas-orientales&b=toros-del-este')) ?>">Estrellas vs Toros</a>
            <a class="chip-link" href="<?= e(url('/comparar?a=republica-dominicana&b=puerto-rico')) ?>">RD vs Puerto Rico</a>
            <a class="chip-link" href="<?= e(url('/comparar?a=venezuela&b=japon')) ?>">Venezuela vs Japón</a>
        </div>

        <div class="compare-board panel">
            <div class="compare-board__header">
                <div class="compare-team">
                    <span class="team-crest team-crest--lg" style="background: <?= e($teamA['color']) ?>"><?= e($teamA['abbr']) ?></span>
                    <div>
                        <h2><a href="<?= e(url('/equipos/' . $teamA['slug'])) ?>"><?= e($teamA['name']) ?></a></h2>
                        <p class="muted"><?= e($teamA['nickname']) ?></p>
                    </div>
                </div>
                <span class="compare-badge">VS</span>
                <div class="compare-team compare-team--right">
                    <div>
                        <h2><a href="<?= e(url('/equipos/' . $teamB['slug'])) ?>"><?= e($teamB['name']) ?></a></h2>
                        <p class="muted"><?= e($teamB['nickname']) ?></p>
                    </div>
                    <span class="team-crest team-crest--lg" style="background: <?= e($teamB['color']) ?>"><?= e($teamB['abbr']) ?></span>
                </div>
            </div>

            <div class="table-wrap">
                <table class="compare-table">
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            $aLeads = $row['num'] && $row['a'] > $row['b'];
                            $bLeads = $row['num'] && $row['b'] > $row['a'];
                            ?>
                            <tr>
                                <td class="compare-val <?= $aLeads ? 'is-leader' : '' ?>"><?= e((string) $row['a']) ?></td>
                                <th scope="row" class="compare-label"><?= e($row['label']) ?></th>
                                <td class="compare-val compare-val--right <?= $bLeads ? 'is-leader' : '' ?>"><?= e((string) $row['b']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="compare-board__footer">
                <a class="btn btn--secondary" href="<?= e(url('/equipos/' . $teamA['slug'])) ?>">Ver ficha de <?= e($teamA['short_name']) ?></a>
                <a class="btn btn--secondary" href="<?= e(url('/equipos/' . $teamB['slug'])) ?>">Ver ficha de <?= e($teamB['short_name']) ?></a>
            </div>
        </div>
    </div>
</section>
