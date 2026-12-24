<?php
declare(strict_types=1);
$lidomTeams = get_lidom_teams();
?>
</main>

<div class="container">
    <?php render_ad_slot('footer_banner', 'horizontal'); ?>
</div>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand--light" href="<?= e(url('/')) ?>">
                <span class="brand__mark" aria-hidden="true">PD</span>
                <span class="brand__text">
                    <strong>PelotaDom</strong>
                    <small>Enciclopedia del Béisbol</small>
                </span>
            </a>
            <p>Guía independiente sobre los torneos, franquicias, campeonatos y estadios del béisbol dominicano, caribeño e internacional.</p>
            <p class="footer-note">Próximamente: cobertura en vivo de marcadores, calendario y posiciones por temporada.</p>
        </div>

        <div>
            <h3>Torneos</h3>
            <ul>
                <?php foreach ($tournaments as $t): ?>
                    <li><a href="<?= e(url('/torneos/' . $t['slug'])) ?>"><?= e($t['short_name']) ?></a></li>
                    <li><a href="<?= e(url('/torneos/' . $t['slug'] . '/campeones')) ?>">Campeones <?= e($t['short_name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <h3>Equipos LIDOM</h3>
            <ul>
                <?php foreach ($lidomTeams as $lt): ?>
                    <li><a href="<?= e(url('/equipos/' . $lt['slug'])) ?>"><?= e($lt['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <h3>Guías y Legal</h3>
            <ul>
                <li><a href="<?= e(url('/equipos')) ?>">Todos los equipos</a></li>
                <li><a href="<?= e(url('/estadios')) ?>">Estadios de la LIDOM</a></li>
                <li><a href="<?= e(url('/comparar')) ?>">Comparador de equipos</a></li>
                <li><a href="<?= e(url('/nosotros')) ?>">Nosotros</a></li>
                <li><a href="<?= e(url('/contacto')) ?>">Contacto</a></li>
                <li><a href="<?= e(url('/privacidad')) ?>">Política de Privacidad</a></li>
                <li><a href="<?= e(url('/terminos')) ?>">Términos de Uso</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <p>&copy; <?= date('Y') ?> PelotaDom.com. Portal informativo independiente sin afiliación oficial con LIDOM, CBPC o MLB.</p>
            <p><a href="<?= e(url('/sitemap.xml')) ?>">Mapa del sitio XML</a></p>
        </div>
    </div>
</footer>

<script src="<?= e(url('/assets/js/app.js')) ?>?v=1.0" defer></script>
</body>
</html>
