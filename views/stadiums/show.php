<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light"><?= e($stadium['city']) ?>, <?= e($stadium['province']) ?></span>
        <h1><?= e($stadium['name']) ?></h1>
        <p class="page-hero__lead"><?= e($stadium['summary']) ?></p>

        <dl class="kpi-strip">
            <div><dt>Inauguración</dt><dd><?= e((string) $stadium['opened']) ?></dd></div>
            <div><dt>Capacidad</dt><dd><?= e($stadium['capacity']) ?></dd></div>
            <div><dt>Superficie</dt><dd><?= e($stadium['surface']) ?></dd></div>
        </dl>
    </div>
</section>

<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <article class="prose-card">
                <h2>Historia del <?= e($stadium['name']) ?></h2>
                <?php foreach ($stadium['history'] as $p): ?>
                    <p><?= e($p) ?></p>
                <?php endforeach; ?>
            </article>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <article class="prose-card">
                <h2>Información útil para visitantes</h2>
                <ul class="styled-list">
                    <?php foreach ($stadium['visitor_tips'] as $tip): ?>
                        <li><?= e($tip) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <?php if (!empty($stadium['faqs'])): ?>
                <div class="section-block">
                    <h2>Preguntas frecuentes</h2>
                    <div class="faq-list">
                        <?php foreach ($stadium['faqs'] as $faq): ?>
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
            <div class="panel">
                <h3>Especificaciones</h3>
                <dl class="meta-list">
                    <div><dt>Ciudad</dt><dd><?= e($stadium['city']) ?></dd></div>
                    <div><dt>Provincia</dt><dd><?= e($stadium['province']) ?></dd></div>
                    <div><dt>Capacidad</dt><dd><?= e($stadium['capacity']) ?></dd></div>
                    <div><dt>Dimensiones</dt><dd><?= e($stadium['dimensions']) ?></dd></div>
                    <div><dt>Terreno</dt><dd><?= e($stadium['surface']) ?></dd></div>
                </dl>
            </div>

            <div class="panel">
                <h3>Equipos locales</h3>
                <ul class="link-stack">
                    <?php foreach ($stadium['teams'] as $ts): ?>
                        <?php if (!isset($teams[$ts])) continue; ?>
                        <?php $tm = $teams[$ts]; ?>
                        <li>
                            <a href="<?= e(url('/equipos/' . $tm['slug'])) ?>">
                                <span class="team-dot" style="background: <?= e($tm['color']) ?>"></span>
                                <?= e($tm['name']) ?> →
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="panel">
                <h3>Otros estadios LIDOM</h3>
                <ul class="link-stack">
                    <?php foreach ($stadiums as $other): ?>
                        <?php if ($other['slug'] === $stadium['slug']) continue; ?>
                        <li><a href="<?= e(url('/estadios/' . $other['slug'])) ?>"><?= e($other['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
