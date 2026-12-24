<?php
declare(strict_types=1);

/**
 * Configuración global de PelotaDom.com
 * Preparada para crecer con resultados en vivo, API y monetización (AdSense).
 */
return [
    'site_name'        => 'PelotaDom',
    'site_tagline'     => 'Enciclopedia del Béisbol Dominicano e Internacional',
    'site_url'         => 'https://pelotadom.com',
    'locale'           => 'es_DO',
    'lang'             => 'es-DO',
    'contact_email'    => 'contacto@pelotadom.com',
    'default_og_image' => '/assets/img/og-pelotadom.svg',

    // Configuración de Google AdSense
    // Cuando te aprueben AdSense, coloca tu Publisher ID (ej: 'ca-pub-XXXXXXXXXXXXXXXX')
    // y los slot IDs correspondientes; cambia 'show_placeholders' a false en producción.
    'ads' => [
        'enabled'           => true,
        'adsense_client'    => '', // Ej: 'ca-pub-XXXXXXXXXXXXXXXX'
        'show_placeholders' => false, // Pon true si deseas ver visualmente dónde van los bloques
        'slots'             => [
            'top_banner'    => '',
            'in_article_1'  => '',
            'in_article_2'  => '',
            'sidebar_rect'  => '',
            'footer_banner' => '',
        ],
    ],

    // Analítica (GA4 - agrega tu ID 'G-XXXXXXXXXX' cuando la actives)
    'analytics' => [
        'ga4_id' => '',
    ],

    // Feature flags para cobertura de temporada y resultados en vivo
    'features' => [
        'live_scores' => false, // Activar al conectar feed/WebSocket en tiempo real
        'standings'   => true,
        'schedule'    => true,
    ],
];
