<?php
declare(strict_types=1);
$lidom         = $tournaments['lidom'];
$caribe        = $tournaments['serie-del-caribe'];
$wbc           = $tournaments['clasico-mundial'];
$lidomTeams    = get_lidom_teams();
$lidomUpcoming = get_games_by_tournament('lidom', 'scheduled');
$lidomRecent   = get_games_by_tournament('lidom', 'final');
$caribeGames   = get_games_by_tournament('serie-del-caribe', 'scheduled');
$wbcResults    = get_games_by_tournament('clasico-mundial', 'final');
?>
<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="scoreboard-hub">
    <div class="container hub-layout">
        <!-- COLUMNA PRINCIPAL (PIZARRAS Y JORNADAS POR LIGA) -->
        <div class="hub-main">
            <!-- Encabezado compacto de portada -->
            <div class="hub-intro">
                <div>
                    <h1>Pelota Invernal Dominicana — LIDOM 2026-27</h1>
                    <p class="muted">Próximos partidos del Round Robin, resultados recientes, tabla de posiciones y fichas completas de los 6 equipos.</p>
                </div>
                <form class="compact-search" action="<?= e(url('/equipos')) ?>" method="get" role="search">
                    <label class="sr-only" for="home-team-q">Buscar equipo</label>
                    <input id="home-team-q" type="search" name="q" placeholder="Buscar equipo..." autocomplete="off">
                    <button class="btn btn--primary btn--sm" type="submit">Ir</button>
                </form>
            </div>

            <!-- RIBBON 1: LIDOM -->
            <div class="league-ribbon" style="--accent: <?= e($lidom['accent']) ?>">
                <div class="league-ribbon__title">
                    <a href="<?= e(url('/torneos/lidom')) ?>"><?= e($lidom['short_name']) ?> · Pelota Invernal</a>
                    <span><?= e($standings['lidom']['active_round']) ?></span>
                </div>
                <div class="league-ribbon__links">
                    <a href="<?= e(url('/torneos/lidom/posiciones')) ?>">Posiciones</a>
                    <a href="<?= e(url('/torneos/lidom/calendario')) ?>">Calendario</a>
                    <a href="<?= e(url('/torneos/lidom/resultados')) ?>">Resultados</a>
                    <a href="<?= e(url('/torneos/lidom/campeones')) ?>">Campeones</a>
                </div>
            </div>

            <!-- Próximos Juegos LIDOM -->
            <div class="games-block">
                <div class="games-block__head">
                    <h2>Próximos juegos — Round Robin</h2>
                    <a class="text-link" href="<?= e(url('/torneos/lidom/calendario')) ?>">Ver calendario completo →</a>
                </div>
                <div class="games-grid">
                    <?php foreach (array_slice($lidomUpcoming, 0, 4) as $g): ?>
                        <?php render_game_card($g); ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Resultados Recientes LIDOM -->
            <div class="games-block">
                <div class="games-block__head">
                    <h2>Resultados anteriores — Cierre Serie Regular</h2>
                    <a class="text-link" href="<?= e(url('/torneos/lidom/resultados')) ?>">Todos los resultados →</a>
                </div>
                <div class="games-grid">
                    <?php foreach ($lidomRecent as $g): ?>
                        <?php render_game_card($g); ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <!-- RIBBON 2: SERIE DEL CARIBE -->
            <div class="league-ribbon" style="--accent: <?= e($caribe['accent']) ?>">
                <div class="league-ribbon__title">
                    <a href="<?= e(url('/torneos/serie-del-caribe')) ?>"><?= e($caribe['name']) ?></a>
                    <span><?= e($standings['serie-del-caribe']['active_round']) ?></span>
                </div>
                <div class="league-ribbon__links">
                    <a href="<?= e(url('/torneos/serie-del-caribe/posiciones')) ?>">Posiciones</a>
                    <a href="<?= e(url('/torneos/serie-del-caribe/calendario')) ?>">Calendario</a>
                    <a href="<?= e(url('/torneos/serie-del-caribe/equipos')) ?>">Países</a>
                    <a href="<?= e(url('/torneos/serie-del-caribe/campeones')) ?>">Campeones</a>
                </div>
            </div>

            <div class="games-block">
                <div class="games-block__head">
                    <h2>Próximos juegos — Apertura Serie del Caribe 2027</h2>
                    <a class="text-link" href="<?= e(url('/torneos/serie-del-caribe/calendario')) ?>">Calendario completo →</a>
                </div>
                <div class="games-grid">
                    <?php foreach ($caribeGames as $g): ?>
                        <?php render_game_card($g); ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- RIBBON 3: CLÁSICO MUNDIAL -->
            <div class="league-ribbon" style="--accent: <?= e($wbc['accent']) ?>">
                <div class="league-ribbon__title">
                    <a href="<?= e(url('/torneos/clasico-mundial')) ?>"><?= e($wbc['name']) ?></a>
                    <span><?= e($standings['clasico-mundial']['active_round']) ?></span>
                </div>
                <div class="league-ribbon__links">
                    <a href="<?= e(url('/torneos/clasico-mundial/posiciones')) ?>">Posiciones</a>
                    <a href="<?= e(url('/torneos/clasico-mundial/resultados')) ?>">Resultados</a>
                    <a href="<?= e(url('/torneos/clasico-mundial/equipos')) ?>">Selecciones</a>
                    <a href="<?= e(url('/torneos/clasico-mundial/campeones')) ?>">Campeones</a>
                </div>
            </div>

            <div class="games-block">
                <div class="games-block__head">
                    <h2>Fase Final — Clásico Mundial 2026</h2>
                    <a class="text-link" href="<?= e(url('/torneos/clasico-mundial/resultados')) ?>">Ver resultados →</a>
                </div>
                <div class="games-grid">
                    <?php foreach ($wbcResults as $g): ?>
                        <?php render_game_card($g); ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Franja de los 6 Equipos LIDOM -->
            <div class="panel">
                <div class="section-head">
                    <h2>Equipos de la Pelota Invernal (LIDOM)</h2>
                    <a class="text-link" href="<?= e(url('/equipos')) ?>">Ver los <?= count($teams) ?> equipos →</a>
                </div>
                <div class="team-pill-grid">
                    <?php foreach ($lidomTeams as $lt): ?>
                        <a class="team-pill-card" href="<?= e(url('/equipos/' . $lt['slug'])) ?>">
                            <span class="team-crest" style="background: <?= e($lt['color']) ?>"><?= e($lt['abbr']) ?></span>
                            <div>
                                <strong><?= e($lt['name']) ?></strong>
                                <small><?= (int) $lt['titles']['lidom'] ?> títulos · <?= e($lt['city']) ?></small>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bloque editorial SEO (bajo las pizarras para posicionamiento orgánico todo el año) -->
            <article class="prose-card seo-editorial">
                <h2>Guía de la Pelota Invernal Dominicana (LIDOM)</h2>
                <p>La <strong>Liga de Béisbol Profesional de la República Dominicana (LIDOM)</strong> reúne cada temporada de otoño-invierno a seis franquicias históricas: <a href="<?= e(url('/equipos/tigres-del-licey')) ?>">Tigres del Licey</a> (24 títulos), <a href="<?= e(url('/equipos/aguilas-cibaenas')) ?>">Águilas Cibaeñas</a> (22), <a href="<?= e(url('/equipos/leones-del-escogido')) ?>">Leones del Escogido</a> (18, bicampeones vigentes), <a href="<?= e(url('/equipos/estrellas-orientales')) ?>">Estrellas Orientales</a> (3), <a href="<?= e(url('/equipos/toros-del-este')) ?>">Toros del Este</a> (3) y <a href="<?= e(url('/equipos/gigantes-del-cibao')) ?>">Gigantes del Cibao</a> (2).</p>

                <h3>Formato de competencia y clasificación</h3>
                <p>Tras 50 partidos de Serie Regular, los cuatro mejores récords avanzan al <strong>Round Robin</strong> (18 juegos por club) para definir a los dos finalistas que disputan la Copa de Campeón Nacional al mejor de siete encuentros y el boleto oficial de República Dominicana a la <a href="<?= e(url('/torneos/serie-del-caribe')) ?>">Serie del Caribe</a>.</p>

                <h3>Estadios, palmarés y comparador</h3>
                <p>En <strong>PelotaDom.com</strong> puedes consultar la <a href="<?= e(url('/torneos/lidom/posiciones')) ?>">tabla de posiciones</a>, filtrar el <a href="<?= e(url('/torneos/lidom/calendario')) ?>">calendario por equipo o mes</a>, explorar la guía de los <a href="<?= e(url('/estadios')) ?>">cinco estadios de la LIDOM</a> o enfrentar cara a cara a dos franquicias en nuestro <a href="<?= e(url('/comparar')) ?>">comparador de equipos</a>.</p>
            </article>
        </div>

        <!-- BARRA LATERAL DERECHA (POSICIONES + ADSENSE + ACCESOS RÁPIDOS) -->
        <aside class="hub-sidebar">
            <?php render_mini_standings('lidom', 0, 'Posiciones LIDOM · Round Robin'); ?>
            <?php render_mini_standings('lidom', 1, 'Serie Regular 2026-27 (Final)'); ?>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>

            <?php render_mini_standings('serie-del-caribe', 0, 'Serie del Caribe 2027'); ?>

            <div class="panel">
                <h3>Estadios de la LIDOM</h3>
                <ul class="link-stack">
                    <?php foreach ($stadiums as $st): ?>
                        <li>
                            <a href="<?= e(url('/estadios/' . $st['slug'])) ?>">
                                <span><?= e($st['short_name']) ?></span>
                                <small class="muted"><?= e($st['city']) ?></small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="panel panel--accent">
                <span class="eyebrow">Herramienta</span>
                <h3>Comparar Equipos</h3>
                <p class="muted">Contrasta campeonatos, fundación y estadios entre dos clubes o selecciones.</p>
                <div class="panel__actions">
                    <a class="btn btn--primary btn--full" href="<?= e(url('/comparar?a=tigres-del-licey&b=aguilas-cibaenas')) ?>">Licey vs Águilas</a>
                </div>
            </div>
        </aside>
    </div>
</section>
