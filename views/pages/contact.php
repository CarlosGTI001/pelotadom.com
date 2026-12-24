<?php
declare(strict_types=1);
?>
<section class="page-hero">
    <div class="container">
        <?php render_breadcrumbs($breadcrumbs); ?>
        <span class="badge badge--light">Comunicación</span>
        <h1>Contacto</h1>
        <p class="page-hero__lead">¿Tienes sugerencias editoriales, correcciones de datos históricos o propuestas de colaboración? Envíanos tu mensaje.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow-container">
        <div class="panel">
            <?php if ($formSuccess): ?>
                <div class="alert alert--success" role="status">
                    <strong>¡Mensaje recibido!</strong> Gracias por escribir a PelotaDom. Nuestro equipo revisará tu consulta a la mayor brevedad.
                </div>
            <?php endif; ?>

            <?php if (!empty($formErrors)): ?>
                <div class="alert alert--error" role="alert">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul>
                        <?php foreach ($formErrors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="contact-form" action="<?= e(url('/contacto')) ?>" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <!-- Campo honeypot oculto para bots -->
                <div class="hp-field" aria-hidden="true">
                    <label for="website">No llenar este campo</label>
                    <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <label for="c-name">Nombre completo</label>
                    <input id="c-name" type="text" name="name" value="<?= e($formData['name']) ?>" required minlength="2">
                </div>

                <div class="form-row">
                    <label for="c-email">Correo electrónico</label>
                    <input id="c-email" type="email" name="email" value="<?= e($formData['email']) ?>" required>
                </div>

                <div class="form-row">
                    <label for="c-subject">Asunto</label>
                    <input id="c-subject" type="text" name="subject" value="<?= e($formData['subject']) ?>" required minlength="3">
                </div>

                <div class="form-row">
                    <label for="c-message">Mensaje</label>
                    <textarea id="c-message" name="message" rows="6" required minlength="15"><?= e($formData['message']) ?></textarea>
                </div>

                <button class="btn btn--primary" type="submit">Enviar mensaje</button>
            </form>

            <p class="muted form-footnote">También puedes escribirnos directamente a <a href="mailto:<?= e($config['contact_email']) ?>"><?= e($config['contact_email']) ?></a>.</p>
        </div>
    </div>
</section>
