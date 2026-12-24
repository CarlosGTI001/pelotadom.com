<?php
declare(strict_types=1);
$lidomTeams = get_lidom_teams();
$ga4Id      = $config['analytics']['ga4_id'] ?? '';
$adsClient  = $config['ads']['adsense_client'] ?? '';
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
    <link rel="stylesheet" href="<?= e(url('/assets/css/main.css')) ?>?v=1.0">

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
                <small>Béisbol RD &amp; Caribe</small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Abrir menú de navegación">
            <span></span><span></span><span></span>
        </button>

        <nav id="main-nav" class="main-nav" aria-label="Navegación principal">
            <ul class="nav-list">
                <li class="nav-item has-dropdown">
                    <a class="nav-link <?= is_active('/torneos') ? 'is-active' : '' ?>" href="<?= e(url('/torneos')) ?>">
                        Torneos <span class="caret" aria-hidden="true">▾</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu--wide">
                        <?php foreach ($tournaments as $t): ?>
                            <div class="dropdown-col">
                                <a class="dropdown-heading" href="<?= e(url('/torneos/' . $t['slug'])) ?>"><?= e($t['short_name']) ?></a>
                                <a href="<?= e(url('/torneos/' . $t['slug'])) ?>">Resumen general</a>
                                <a href="<?= e(url('/torneos/' . $t['slug'] . '/equipos')) ?>">Equipos</a>
                                <a href="<?= e(url('/torneos/' . $t['slug'] . '/campeones')) ?>">Campeones</a>
                                <a href="<?= e(url('/torneos/' . $t['slug'] . '/formato')) ?>">Formato y reglas</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </li>

                <li class="nav-item has-dropdown">
                    <a class="nav-link <?= is_active('/equipos') ? 'is-active' : '' ?>" href="<?= e(url('/equipos')) ?>">
                        Equipos <span class="caret" aria-hidden="true">▾</span>
                    </a>
                    <div class="dropdown-menu">
                        <span class="dropdown-label">LIDOM (RD)</span>
                        <?php foreach ($lidomTeams as $lt): ?>
                            <a href="<?= e(url('/equipos/' . $lt['slug'])) ?>">
                                <span class="team-dot" style="background: <?= e($lt['color']) ?>"></span>
                                <?= e($lt['name']) ?>
                            </a>
                        <?php endforeach; ?>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-all" href="<?= e(url('/equipos')) ?>">Ver los <?= count($teams) ?> equipos y selecciones →</a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= is_active('/estadios') ? 'is-active' : '' ?>" href="<?= e(url('/estadios')) ?>">Estadios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= is_active('/comparar') ? 'is-active' : '' ?>" href="<?= e(url('/comparar')) ?>">Comparar</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= is_active('/torneos/lidom/campeones', true) ? 'is-active' : '' ?>" href="<?= e(url('/torneos/lidom/campeones')) ?>">Campeones</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Barra rápida de torneos -->
    <div class="subbar">
        <div class="container subbar-inner">
            <span class="subbar-label">Explorar rápido:</span>
            <div class="subbar-links">
                <a href="<?= e(url('/torneos/lidom')) ?>" class="<?= is_active('/torneos/lidom') ? 'is-active' : '' ?>">LIDOM</a>
                <a href="<?= e(url('/torneos/serie-del-caribe')) ?>" class="<?= is_active('/torneos/serie-del-caribe') ? 'is-active' : '' ?>">Serie del Caribe</a>
                <a href="<?= e(url('/torneos/clasico-mundial')) ?>" class="<?= is_active('/torneos/clasico-mundial') ? 'is-active' : '' ?>">Clásico Mundial</a>
                <a href="<?= e(url('/estadios')) ?>" class="<?= is_active('/estadios') ? 'is-active' : '' ?>">Estadios RD</a>
                <a href="<?= e(url('/comparar?a=tigres-del-licey&b=aguilas-cibaenas')) ?>">Licey vs Águilas</a>
            </div>
        </div>
    </div>
</header>

<main id="contenido-principal" class="site-main">
