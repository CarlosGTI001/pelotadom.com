<?php
declare(strict_types=1);
?>
<section class="section">
    <div class="container not-found">
        <span class="badge">Error 404</span>
        <h1>Esta jugada se fue de foul</h1>
        <p>La dirección que buscas no existe o fue movida. Puedes continuar explorando nuestros torneos, equipos y estadios desde aquí:</p>
        <div class="not-found__actions">
            <a class="btn btn--primary" href="<?= e(url('/')) ?>">Volver al inicio</a>
            <a class="btn btn--secondary" href="<?= e(url('/torneos/lidom')) ?>">Ver LIDOM</a>
            <a class="btn btn--secondary" href="<?= e(url('/equipos')) ?>">Directorio de equipos</a>
            <a class="btn btn--secondary" href="<?= e(url('/estadios')) ?>">Estadios RD</a>
        </div>
    </div>
</section>
