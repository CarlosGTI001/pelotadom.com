<?php
declare(strict_types=1);
$lidom      = $tournaments['lidom'];
$lidomTeams = get_lidom_teams();
?>
<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <span class="eyebrow">Guía de referencia del béisbol dominicano e internacional</span>
            <h1>Torneos, equipos, campeones y estadios en un solo lugar</h1>
            <p class="hero__lead">
                Explora la historia, el palmarés actualizado, el formato de competencia y las sedes oficiales de la
                <strong>LIDOM</strong>, la <strong>Serie del Caribe</strong> y el <strong>Clásico Mundial de Béisbol</strong>.
            </p>

            <form class="hero-search" action="<?= e(url('/equipos')) ?>" method="get" role="search">
                <label class="sr-only" for="hero-q">Buscar equipo o selección</label>
                <input id="hero-q" type="search" name="q" placeholder="Buscar equipo (ej. Licey, Águilas, Venezuela, Japón)..." autocomplete="off">
                <button class="btn btn--primary" type="submit">Buscar</button>
            </form>

            <div class="hero__metrics">
                <div><strong><?= count($tournaments) ?></strong><span>Torneos principales</span></div>
                <div><strong><?= count($teams) ?></strong><span>Equipos y selecciones</span></div>
                <div><strong><?= count($stadiums) ?></strong><span>Estadios LIDOM</span></div>
            </div>
        </div>

        <aside class="hero-card">
            <div class="hero-card__head">
                <span class="pill pill--accent">Campeones vigentes</span>
                <h2>Panorama actual</h2>
            </div>
            <ul class="champion-summary">
                <?php foreach ($tournaments as $t): ?>
                    <li>
                        <div>
                            <small><?= e($t['short_name']) ?></small>
                            <strong><?= e($t['current_champion']) ?></strong>
                        </div>
                        <a class="chip-link" href="<?= e(url('/torneos/' . $t['slug'] . '/campeones')) ?>">Palmarés →</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn--secondary btn--full" href="<?= e(url('/comparar?a=tigres-del-licey&b=aguilas-cibaenas')) ?>">
                Comparar equipos cara a cara
            </a>
        </aside>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Navegación por competencia</span>
                <h2>Torneos principales</h2>
            </div>
            <a class="text-link" href="<?= e(url('/torneos')) ?>">Ver todos los torneos →</a>
        </div>

        <div class="card-grid card-grid--3">
            <?php foreach ($tournaments as $t): ?>
                <article class="card tournament-card" style="--accent: <?= e($t['accent']) ?>">
                    <div class="tournament-card__bar"></div>
                    <span class="badge"><?= e($t['badge']) ?></span>
                    <h3><a href="<?= e(url('/torneos/' . $t['slug'])) ?>"><?= e($t['name']) ?></a></h3>
                    <p><?= e($t['summary']) ?></p>

                    <dl class="meta-list">
                        <div><dt>Época</dt><dd><?= e($t['season_span']) ?></dd></div>
                        <div><dt>Más títulos</dt><dd><?= e($t['most_titles']) ?></dd></div>
                        <div><dt>Vigente</dt><dd><?= e($t['current_champion']) ?></dd></div>
                    </dl>

                    <div class="card-links">
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/equipos')) ?>">Equipos</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/campeones')) ?>">Campeones</a>
                        <a href="<?= e(url('/torneos/' . $t['slug'] . '/formato')) ?>">Formato</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--tinted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Pelota Invernal Dominicana</span>
                <h2>Las 6 franquicias de la LIDOM</h2>
            </div>
            <a class="text-link" href="<?= e(url('/equipos')) ?>">Ver los <?= count($teams) ?> equipos y selecciones →</a>
        </div>

        <div class="card-grid card-grid--3">
            <?php foreach ($lidomTeams as $team): ?>
                <article class="card team-card">
                    <div class="team-card__top">
                        <span class="team-crest" style="background: <?= e($team['color']) ?>"><?= e($team['abbr']) ?></span>
                        <div>
                            <h3><a href="<?= e(url('/equipos/' . $team['slug'])) ?>"><?= e($team['name']) ?></a></h3>
                            <p class="muted"><?= e($team['city']) ?> · Fundado en <?= e((string) $team['founded']) ?></p>
                        </div>
                    </div>
                    <p class="team-card__summary"><?= e($team['summary']) ?></p>
                    <div class="team-card__stats">
                        <span><strong><?= (int) $team['titles']['lidom'] ?></strong> LIDOM</span>
                        <span><strong><?= (int) $team['titles']['serie-del-caribe'] ?></strong> Serie del Caribe</span>
                        <a class="text-link" href="<?= e(url('/equipos/' . $team['slug'])) ?>">Ver ficha →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('in_article_1', 'in-article'); ?>
</div>

<section class="section">
    <div class="container split-layout">
        <div>
            <div class="section-head">
                <div>
                    <span class="eyebrow">Estadios oficiales</span>
                    <h2>Parques de la LIDOM</h2>
                </div>
                <a class="text-link" href="<?= e(url('/estadios')) ?>">Guía completa →</a>
            </div>
            <div class="stadium-list">
                <?php foreach ($stadiums as $st): ?>
                    <a class="stadium-row" href="<?= e(url('/estadios/' . $st['slug'])) ?>">
                        <div>
                            <strong><?= e($st['name']) ?></strong>
                            <small><?= e($st['city']) ?> · Inaugurado en <?= e((string) $st['opened']) ?></small>
                        </div>
                        <span class="badge"><?= e($st['capacity']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="panel">
            <span class="eyebrow">Palmarés histórico LIDOM</span>
            <h2>Tabla de campeonatos</h2>
            <p class="muted">Títulos totales acumulados en la historia del circuito profesional dominicano.</p>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Equipo</th>
                        <th class="num">Títulos</th>
                        <th class="num">Último</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lidom['titles_table'] as $row): ?>
                        <tr>
                            <td><a href="<?= e(url('/equipos/' . $row['slug'])) ?>"><?= e($row['team']) ?></a></td>
                            <td class="num"><strong><?= (int) $row['titles'] ?></strong></td>
                            <td class="num"><?= e($row['last_title']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="panel__actions">
                <a class="btn btn--secondary btn--full" href="<?= e(url('/torneos/lidom/campeones')) ?>">Ver historial completo de finales</a>
            </div>
        </aside>
    </div>
</section>

<section class="section section--cta">
    <div class="container cta-box">
        <div>
            <span class="eyebrow eyebrow--light">Herramienta interactiva</span>
            <h2>¿Licey o Águilas? ¿República Dominicana o Puerto Rico?</h2>
            <p>Usa nuestro comparador cara a cara para contrastar campeonatos, fundación, estadios y trayectoria internacional entre cualquier par de equipos.</p>
        </div>
        <div class="cta-box__actions">
            <a class="btn btn--primary" href="<?= e(url('/comparar?a=tigres-del-licey&b=aguilas-cibaenas')) ?>">Abrir comparador</a>
            <a class="btn btn--ghost" href="<?= e(url('/comparar?a=republica-dominicana&b=puerto-rico')) ?>">RD vs Puerto Rico</a>
        </div>
    </div>
</section>
