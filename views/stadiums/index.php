<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Parques de béisbol</span>
        <h1>Estadios de la LIDOM</h1>
        <p class="page-hero__lead">Guía completa de los cinco estadios profesionales de la República Dominicana: capacidad, dimensiones, historia, ubicación y equipos locales.</p>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container">
        <div class="card-grid card-grid--2">
            <?php foreach ($stadiums as $st): ?>
                <article class="card stadium-card">
                    <div class="stadium-card__head">
                        <span class="badge"><?= e($st['city']) ?></span>
                        <span class="muted">Inaugurado en <?= e((string) $st['opened']) ?></span>
                    </div>
                    <h2><a href="<?= e(url('/estadios/' . $st['slug'])) ?>"><?= e($st['name']) ?></a></h2>
                    <p><?= e($st['summary']) ?></p>

                    <dl class="meta-list">
                        <div><dt>Capacidad</dt><dd><?= e($st['capacity']) ?></dd></div>
                        <div><dt>Dimensiones</dt><dd><?= e($st['dimensions']) ?></dd></div>
                        <div>
                            <dt>Equipo(s) sede</dt>
                            <dd>
                                <?php
                                $teamLinks = [];
                                foreach ($st['teams'] as $ts) {
                                    if (isset($teams[$ts])) {
                                        $teamLinks[] = '<a href="' . e(url('/equipos/' . $ts)) . '">' . e($teams[$ts]['name']) . '</a>';
                                    }
                                }
                                echo implode(' · ', $teamLinks);
                                ?>
                            </dd>
                        </div>
                    </dl>

                    <div class="card-links">
                        <a href="<?= e(url('/estadios/' . $st['slug'])) ?>">Ver guía completa del estadio →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
