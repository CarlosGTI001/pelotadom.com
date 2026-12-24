<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Legal</span>
        <h1>Política de Privacidad y Cookies</h1>
        <p class="page-hero__lead">Última actualización: <?= date('d/m/Y') ?>. Transparencia sobre el tratamiento de datos, analítica y publicidad en PelotaDom.com.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow-container">
        <article class="prose-card">
            <h2>1. Información que recopilamos</h2>
            <p>PelotaDom.com es un portal informativo de acceso libre que no requiere registro de usuarios. Solo recopilamos datos personales cuando nos los proporcionas voluntariamente a través del formulario de contacto (nombre, correo electrónico y mensaje) con el único fin de responder a tu consulta.</p>

            <h2>2. Uso de cookies y tecnologías similares</h2>
            <p>Este sitio puede utilizar cookies técnicas necesarias para su funcionamiento (como protección CSRF de formularios) y cookies de análisis o publicidad proporcionadas por terceros para medir el rendimiento del contenido y financiar la operación del portal.</p>

            <h2>3. Publicidad de terceros (Google AdSense)</h2>
            <p>PelotaDom.com puede mostrar anuncios servidos por <strong>Google AdSense</strong> y sus socios publicitarios. Proveedores externos, incluido Google, utilizan cookies para mostrar anuncios relevantes basados en las visitas previas del usuario a este u otros sitios web.</p>
            <p>Puedes inhabilitar la publicidad personalizada en cualquier momento visitando la <a href="https://www.google.com/settings/ads" rel="noopener noreferrer" target="_blank">Configuración de anuncios de Google</a> o gestionando las preferencias de cookies directamente desde tu navegador.</p>

            <h2>4. Analítica web</h2>
            <p>Podemos emplear herramientas de medición de tráfico (como Google Analytics 4) para comprender de forma agregada qué secciones resultan más útiles para los lectores, sin vender ni ceder información personal identificable a terceros.</p>

            <h2>5. Enlaces a sitios externos</h2>
            <p>Nuestro sitio puede incluir enlaces hacia portales de referencia o configuraciones de terceros. PelotaDom.com no se responsabiliza por las políticas de privacidad ni por el contenido de dichos sitios externos.</p>

            <h2>6. Contacto y derechos del usuario</h2>
            <p>Si deseas solicitar información, actualización o eliminación de cualquier dato enviado mediante nuestro formulario, puedes escribirnos a <a href="mailto:<?= e($config['contact_email']) ?>"><?= e($config['contact_email']) ?></a> o utilizar la <a href="<?= e(url('/contacto')) ?>">sección de contacto</a>.</p>
        </article>
    </div>
</section>
