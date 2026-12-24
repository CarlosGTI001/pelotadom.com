<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Institucional</span>
        <h1>Sobre PelotaDom.com</h1>
        <p class="page-hero__lead">Un proyecto editorial independiente dedicado a documentar con claridad, rigor histórico y velocidad el béisbol dominicano y sus torneos internacionales.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow-container">
        <article class="prose-card">
            <h2>Nuestra misión</h2>
            <p><strong>PelotaDom.com</strong> nace para ofrecer a los fanáticos del béisbol en la República Dominicana y la diáspora una guía moderna, rápida y bien organizada donde consultar la historia de cada franquicia, el palmarés oficial de los torneos, los formatos de competencia y la información práctica de cada estadio.</p>

            <h2>Qué cubrimos actualmente</h2>
            <ul class="styled-list">
                <li><strong>LIDOM:</strong> fichas completas de las seis franquicias, historial de campeonatos, reglas del circuito y guía de sus cinco estadios.</li>
                <li><strong>Serie del Caribe:</strong> historial por país, campeones recientes y delegaciones participantes.</li>
                <li><strong>Clásico Mundial de Béisbol:</strong> selecciones destacadas, historial hasta 2026 y reglamento del torneo.</li>
                <li><strong>Herramientas propias:</strong> directorio filtrable de equipos y comparador cara a cara.</li>
            </ul>

            <h2>Independencia editorial</h2>
            <p>PelotaDom.com es un medio informativo independiente y no mantiene afiliación oficial con la Liga de Béisbol Profesional de la República Dominicana (LIDOM), la Confederación de Béisbol Profesional del Caribe (CBPC) ni Major League Baseball (MLB). Los nombres de equipos, marcas y torneos se utilizan exclusivamente con fines informativos y periodísticos.</p>

            <p>¿Encontraste algún dato histórico que podamos enriquecer o corregir? Escríbenos desde nuestra <a href="<?= e(url('/contacto')) ?>">página de contacto</a>.</p>
        </article>
    </div>
</section>
