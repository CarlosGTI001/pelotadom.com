<?php
declare(strict_types=1);
include __DIR__ . '/_tabs.php';
?>
<div class="container">
    <?php render_ad_slot('top_banner', 'horizontal'); ?>
</div>

<section class="section">
    <div class="container content-with-sidebar">
        <div class="main-col">
            <article class="prose-card">
                <h2>Cómo se juega <?= e($tournament['name']) ?></h2>
                <p><?= e($tournament['format_intro']) ?></p>

                <div class="phase-list">
                    <?php foreach ($tournament['format_phases'] as $phase): ?>
                        <div class="phase-item">
                            <div class="phase-item__head">
                                <h3><?= e($phase['name']) ?></h3>
                                <span class="badge"><?= e($phase['games']) ?></span>
                            </div>
                            <p><?= e($phase['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <?php render_ad_slot('in_article_1', 'in-article'); ?>

            <article class="prose-card">
                <h2>Criterios de desempate y reglas especiales</h2>
                <ul class="styled-list">
                    <?php foreach ($tournament['tiebreakers'] as $rule): ?>
                        <li><?= e($rule) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <div class="section-block">
                <h2>Preguntas frecuentes sobre el formato</h2>
                <div class="faq-list">
                    <?php foreach ($tournament['faqs'] as $faq): ?>
                        <details class="faq-item">
                            <summary><?= e($faq['q']) ?></summary>
                            <p><?= e($faq['a']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside class="sidebar">
            <div class="panel">
                <h3>Otros torneos</h3>
                <ul class="link-stack">
                    <?php foreach ($tournaments as $other): ?>
                        <?php if ($other['slug'] === $tournament['slug']) continue; ?>
                        <li><a href="<?= e(url('/torneos/' . $other['slug'] . '/formato')) ?>">Formato de <?= e($other['short_name']) ?> →</a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php render_ad_slot('sidebar_rect', 'rectangle'); ?>
        </aside>
    </div>
</section>
