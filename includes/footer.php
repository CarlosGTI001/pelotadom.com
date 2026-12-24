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
                    <small>Pelota Invernal &amp; Caribe</small>
                </span>
            </a>
            <p>Portal independiente de béisbol dominicano e internacional: posiciones, calendario, resultados, fichas de equipos, palmarés y estadios de la LIDOM, Serie del Caribe y Clásico Mundial.</p>
        </div>

        <div>
            <h3>LIDOM</h3>
            <ul>
                <li><a href="<?= e(url('/torneos/lidom')) ?>">Portada LIDOM</a></li>
                <li><a href="<?= e(url('/torneos/lidom/posiciones')) ?>">Tabla de Posiciones</a></li>
                <li><a href="<?= e(url('/torneos/lidom/calendario')) ?>">Calendario de Juegos</a></li>
                <li><a href="<?= e(url('/torneos/lidom/resultados')) ?>">Resultados Anteriores</a></li>
                <li><a href="<?= e(url('/torneos/lidom/campeones')) ?>">Campeones Históricos</a></li>
                <li><a href="<?= e(url('/estadios')) ?>">Estadios de la LIDOM</a></li>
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
            <h3>Más Torneos y Legal</h3>
            <ul>
                <li><a href="<?= e(url('/torneos/serie-del-caribe')) ?>">Serie del Caribe</a></li>
                <li><a href="<?= e(url('/torneos/clasico-mundial')) ?>">Clásico Mundial</a></li>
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
            <p><a href="<?= e(url('/sitemap.xml')) ?>">Sitemap XML</a> · <a href="<?= e(url('/api/games')) ?>">API Juegos JSON</a></p>
        </div>
    </div>
</footer>

<script src="<?= e(url('/assets/js/app.js')) ?>?v=2.0" defer></script>
</body>
</html>
