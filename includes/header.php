<?php
declare(strict_types=1);
$lidomTeams  = get_lidom_teams();
$caribeTeams = array_slice(get_teams_by_tournament('serie-del-caribe'), 0, 8);
$wbcTeams    = array_slice(get_teams_by_tournament('clasico-mundial'), 0, 8);
$ga4Id       = $config['analytics']['ga4_id'] ?? '';
$adsClient   = $config['ads']['adsense_client'] ?? '';
?>
<!doctype html>
<html lang="<?= e($config['lang']) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($seo['title']) ?></title>
    <meta name="description" content="<?= e($seo['description']) ?>">
    <meta name="robots" content="<?= e($seo['robots']) ?>">
    <link rel="canonical" href="<?= e($seo['canonical']) ?>">

    <!-- Open Graph / Redes Sociales -->
    <meta property="og:site_name" content="<?= e($config['site_name']) ?>">
    <meta property="og:locale" content="<?= e($config['locale']) ?>">
    <meta property="og:type" content="<?= e($seo['og_type']) ?>">
    <meta property="og:title" content="<?= e($seo['title']) ?>">
    <meta property="og:description" content="<?= e($seo['description']) ?>">
    <meta property="og:url" content="<?= e($seo['canonical']) ?>">
    <meta property="og:image" content="<?= e(site_url($config['default_og_image'])) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($seo['title']) ?>">
    <meta name="twitter:description" content="<?= e($seo['description']) ?>">

    <!-- Favicon & Theme -->
    <link rel="icon" type="image/svg+xml" href="<?= e(url('/assets/img/favicon.svg')) ?>">
    <meta name="theme-color" content="#0b1f3a">

    <!-- Tipografía -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <!-- Estilos -->
    <link rel="stylesheet" href="<?= e(url('/assets/css/main.css')) ?>?v=2.0">

    <!-- Datos Estructurados JSON-LD -->
    <?php render_json_ld($seo['schemas']); ?>

    <?php if ($adsClient !== ''): ?>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= e($adsClient) ?>" crossorigin="anonymous"></script>
    <?php endif; ?>

    <?php if ($ga4Id !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga4Id) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= e($ga4Id) ?>');
    </script>
    <?php endif; ?>
</head>
<body>
<a class="skip-link" href="#contenido-principal">Saltar al contenido principal</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="PelotaDom Inicio">
            <span class="brand__mark" aria-hidden="true">PD</span>
            <span class="brand__text">
                <strong>PelotaDom</strong>
                <small>Pelota Invernal &amp; Caribe</small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Abrir menú de navegación">
            <span></span><span></span><span></span>
        </button>

        <nav id="main-nav" class="main-nav" aria-label="Navegación principal">
            <ul class="nav-list">
                <!-- Menú directo LIDOM -->
                <li class="nav-item has-dropdown">
                    <a class="nav-link <?= is_active('/torneos/lidom') ? 'is-active' : '' ?>" href="<?= e(url('/torneos/lidom')) ?>">
                        Pelota Invernal <span class="caret" aria-hidden="true">▾</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu--cols2">
                        <div class="dropdown-col">
                            <span class="dropdown-label">LIDOM 2026-27</span>
                            <a href="<?= e(url('/torneos/lidom')) ?>">Portada LIDOM</a>
                            <a href="<?= e(url('/torneos/lidom/posiciones')) ?>">Posiciones</a>
                            <a href="<?= e(url('/torneos/lidom/calendario')) ?>">Calendario</a>
                            <a href="<?= e(url('/torneos/lidom/resultados')) ?>">Resultados</a>
                            <a href="<?= e(url('/torneos/lidom/campeones')) ?>">Campeones</a>
                            <a href="<?= e(url('/torneos/lidom/formato')) ?>">Formato</a>
                        </div>
                        <div class="dropdown-col">
                            <span class="dropdown-label">Equipos LIDOM</span>
                            <?php foreach ($lidomTeams as $lt): ?>
                                <a href="<?= e(url('/equipos/' . $lt['slug'])) ?>">
                                    <span class="team-dot" style="background: <?= e($lt['color']) ?>"></span>
                                    <?= e($lt['short_name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </li>

                <!-- Menú directo Serie del Caribe -->
                <li class="nav-item has-dropdown">
                    <a class="nav-link <?= is_active('/torneos/serie-del-caribe') ? 'is-active' : '' ?>" href="<?= e(url('/torneos/serie-del-caribe')) ?>">
                        Serie del Caribe <span class="caret" aria-hidden="true">▾</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu--cols2">
                        <div class="dropdown-col">
                            <span class="dropdown-label">Torneo CBPC</span>
                            <a href="<?= e(url('/torneos/serie-del-caribe')) ?>">Resumen</a>
                            <a href="<?= e(url('/torneos/serie-del-caribe/posiciones')) ?>">Posiciones</a>
                            <a href="<?= e(url('/torneos/serie-del-caribe/calendario')) ?>">Calendario</a>
                            <a href="<?= e(url('/torneos/serie-del-caribe/resultados')) ?>">Resultados</a>
                            <a href="<?= e(url('/torneos/serie-del-caribe/campeones')) ?>">Campeones</a>
                        </div>
                        <div class="dropdown-col">
                            <span class="dropdown-label">Delegaciones</span>
                            <?php foreach ($caribeTeams as $ct): ?>
                                <a href="<?= e(url('/equipos/' . $ct['slug'])) ?>">
                                    <span class="team-dot" style="background: <?= e($ct['color']) ?>"></span>
                                    <?= e($ct['short_name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </li>

                <!-- Menú directo Clásico Mundial -->
                <li class="nav-item has-dropdown">
                    <a class="nav-link <?= is_active('/torneos/clasico-mundial') ? 'is-active' : '' ?>" href="<?= e(url('/torneos/clasico-mundial')) ?>">
                        Clásico Mundial <span class="caret" aria-hidden="true">▾</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu--cols2">
                        <div class="dropdown-col">
                            <span class="dropdown-label">WBC</span>
                            <a href="<?= e(url('/torneos/clasico-mundial')) ?>">Resumen</a>
                            <a href="<?= e(url('/torneos/clasico-mundial/posiciones')) ?>">Posiciones</a>
                            <a href="<?= e(url('/torneos/clasico-mundial/calendario')) ?>">Calendario</a>
                            <a href="<?= e(url('/torneos/clasico-mundial/resultados')) ?>">Resultados</a>
                            <a href="<?= e(url('/torneos/clasico-mundial/campeones')) ?>">Campeones</a>
                        </div>
                        <div class="dropdown-col">
                            <span class="dropdown-label">Selecciones</span>
                            <?php foreach ($wbcTeams as $wt): ?>
                                <a href="<?= e(url('/equipos/' . $wt['slug'])) ?>">
                                    <span class="team-dot" style="background: <?= e($wt['color']) ?>"></span>
                                    <?= e($wt['short_name']) ?>
                                </a>
                            <?php endforeach; ?>
                            <a class="dropdown-all" href="<?= e(url('/torneos/clasico-mundial/equipos')) ?>">Ver todas →</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= is_active('/estadios') ? 'is-active' : '' ?>" href="<?= e(url('/estadios')) ?>">Estadios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= is_active('/comparar') ? 'is-active' : '' ?>" href="<?= e(url('/comparar')) ?>">Comparar</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Barra rápida deportiva -->
    <div class="subbar">
        <div class="container subbar-inner">
            <span class="subbar-label">Acceso rápido:</span>
            <div class="subbar-links">
                <a href="<?= e(url('/torneos/lidom/posiciones')) ?>" class="<?= is_active('/torneos/lidom/posiciones', true) ? 'is-active' : '' ?>">Posiciones LIDOM</a>
                <a href="<?= e(url('/torneos/lidom/calendario')) ?>" class="<?= is_active('/torneos/lidom/calendario', true) ? 'is-active' : '' ?>">Calendario LIDOM</a>
                <a href="<?= e(url('/torneos/lidom/resultados')) ?>" class="<?= is_active('/torneos/lidom/resultados', true) ? 'is-active' : '' ?>">Resultados LIDOM</a>
                <a href="<?= e(url('/torneos/serie-del-caribe/calendario')) ?>" class="<?= is_active('/torneos/serie-del-caribe/calendario', true) ? 'is-active' : '' ?>">Serie del Caribe 2027</a>
                <a href="<?= e(url('/torneos/clasico-mundial/resultados')) ?>" class="<?= is_active('/torneos/clasico-mundial/resultados', true) ? 'is-active' : '' ?>">Clásico Mundial</a>
                <a href="<?= e(url('/equipos')) ?>" class="<?= is_active('/equipos', true) ? 'is-active' : '' ?>">Todos los Equipos</a>
            </div>
        </div>
    </div>
</header>

<main id="contenido-principal" class="site-main">
