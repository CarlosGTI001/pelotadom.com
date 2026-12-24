<?php
declare(strict_types=1);

/**
 * Front Controller & Router de PelotaDom.com
 * Centraliza todas las rutas limpias, valida entidades y garantiza HTTP 404 reales.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config      = require __DIR__ . '/config/app.php';
$tournaments = require __DIR__ . '/data/tournaments.php';
$stadiums    = require __DIR__ . '/data/stadiums.php';
$teams       = require __DIR__ . '/data/teams.php';

require __DIR__ . '/includes/helpers.php';

// Normalizar ruta solicitada
$requestUri  = $_SERVER['REQUEST_URI'] ?? '/';
$rawPath     = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$currentPath = ($rawPath === '/') ? '/' : rtrim($rawPath, '/');
$method      = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// =============================================================================
// 1. SITEMAP XML DINÁMICO (/sitemap.xml)
// =============================================================================
if ($currentPath === '/sitemap.xml') {
    require __DIR__ . '/views/sitemap.php';
    exit;
}

// =============================================================================
// 2. PORTADA (/)
// =============================================================================
if ($currentPath === '/') {
    $homeSchemas = [
        [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => $config['site_name'],
            'url'      => site_url('/'),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => site_url('/equipos') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => $config['site_name'],
            'url'      => site_url('/'),
        ],
    ];

    render_view('home.php', [
        'seo' => [
            'title'       => 'PelotaDom: Equipos, Campeones y Estadios de LIDOM, Serie del Caribe y Clásico Mundial',
            'description' => 'Explora la guía completa del béisbol dominicano e internacional: fichas de equipos, historial de campeones, estadios de la LIDOM y comparador cara a cara.',
            'canonical'   => site_url('/'),
            'schemas'     => $homeSchemas,
        ],
    ]);
    exit;
}

// =============================================================================
// 3. TORNEOS (/torneos, /torneos/{slug}, /equipos, /campeones, /formato)
// =============================================================================
if ($currentPath === '/torneos') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Torneos', 'url' => '/torneos'],
    ];
    render_view('tournaments/index.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Torneos de Béisbol: LIDOM, Serie del Caribe y Clásico Mundial | PelotaDom',
            'description' => 'Directorio completo de torneos cubiertos en PelotaDom: LIDOM, Serie del Caribe y Clásico Mundial de Béisbol con equipos, campeones y formato.',
            'canonical'   => site_url('/torneos'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if (preg_match('#^/torneos/([a-z0-9-]+)(?:/(equipos|campeones|formato))?$#', $currentPath, $m)) {
    $slug   = $m[1];
    $subtab = $m[2] ?? 'resumen';

    if (isset($tournaments[$slug])) {
        $tournament      = $tournaments[$slug];
        $tournamentTeams = get_teams_by_tournament($slug);

        $breadcrumbs = [
            ['label' => 'Inicio', 'url' => '/'],
            ['label' => 'Torneos', 'url' => '/torneos'],
            ['label' => $tournament['short_name'], 'url' => '/torneos/' . $slug],
        ];

        $schemas = [
            [
                '@context'    => 'https://schema.org',
                '@type'       => 'SportsOrganization',
                'name'        => $tournament['name'],
                'sport'       => 'Baseball',
                'url'         => site_url('/torneos/' . $slug),
                'description' => $tournament['summary'],
            ],
        ];

        if ($subtab === 'resumen') {
            $schemas[] = build_breadcrumb_schema($breadcrumbs);
            $schemas[] = build_faq_schema($tournament['faqs']);
            render_view('tournaments/show.php', [
                'tournament'      => $tournament,
                'tournamentTeams' => $tournamentTeams,
                'activeTab'       => 'resumen',
                'breadcrumbs'     => $breadcrumbs,
                'seo'             => [
                    'title'       => $tournament['seo_title'],
                    'description' => $tournament['seo_desc'],
                    'canonical'   => site_url('/torneos/' . $slug),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }

        if ($subtab === 'equipos') {
            $breadcrumbs[] = ['label' => 'Equipos', 'url' => '/torneos/' . $slug . '/equipos'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            render_view('tournaments/teams.php', [
                'tournament'      => $tournament,
                'tournamentTeams' => $tournamentTeams,
                'activeTab'       => 'equipos',
                'breadcrumbs'     => $breadcrumbs,
                'seo'             => [
                    'title'       => 'Equipos de ' . $tournament['short_name'] . ': Historia y Títulos | PelotaDom',
                    'description' => 'Lista completa de equipos y delegaciones participantes en ' . $tournament['name'] . ', con títulos, fundación y fichas detalladas.',
                    'canonical'   => site_url('/torneos/' . $slug . '/equipos'),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }

        if ($subtab === 'campeones') {
            $breadcrumbs[] = ['label' => 'Campeones', 'url' => '/torneos/' . $slug . '/campeones'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            render_view('tournaments/champions.php', [
                'tournament'  => $tournament,
                'activeTab'   => 'campeones',
                'breadcrumbs' => $breadcrumbs,
                'seo'         => [
                    'title'       => 'Campeones de ' . $tournament['short_name'] . ': Palmarés Histórico Completo | PelotaDom',
                    'description' => 'Tabla histórica de títulos y lista de campeones recientes de ' . $tournament['name'] . '. Descubre qué equipo lidera el palmarés.',
                    'canonical'   => site_url('/torneos/' . $slug . '/campeones'),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }

        if ($subtab === 'formato') {
            $breadcrumbs[] = ['label' => 'Formato', 'url' => '/torneos/' . $slug . '/formato'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            $schemas[]     = build_faq_schema($tournament['faqs']);
            render_view('tournaments/format.php', [
                'tournament'  => $tournament,
                'activeTab'   => 'formato',
                'breadcrumbs' => $breadcrumbs,
                'seo'         => [
                    'title'       => 'Formato y Reglas de ' . $tournament['short_name'] . ' | PelotaDom',
                    'description' => 'Cómo se juega ' . $tournament['name'] . ': fases del torneo, cantidad de partidos, criterios de desempate y clasificación.',
                    'canonical'   => site_url('/torneos/' . $slug . '/formato'),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }
    }
}

// =============================================================================
// 4. EQUIPOS (/equipos y /equipos/{slug})
// =============================================================================
if ($currentPath === '/equipos') {
    $selectedTournament = $_GET['torneo'] ?? '';
    if ($selectedTournament !== '' && !isset($tournaments[$selectedTournament])) {
        $selectedTournament = '';
    }
    $searchQuery = trim((string) ($_GET['q'] ?? ''));

    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Equipos', 'url' => '/equipos'],
    ];

    render_view('teams/index.php', [
        'selectedTournament' => $selectedTournament,
        'searchQuery'        => $searchQuery,
        'breadcrumbs'        => $breadcrumbs,
        'seo'                => [
            'title'       => 'Equipos de Béisbol: LIDOM, Serie del Caribe y Clásico Mundial | PelotaDom',
            'description' => 'Directorio interactivo de los equipos de la LIDOM y las selecciones de la Serie del Caribe y el Clásico Mundial de Béisbol.',
            'canonical'   => site_url('/equipos'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if (preg_match('#^/equipos/([a-z0-9-]+)$#', $currentPath, $m)) {
    $slug = $m[1];
    if (isset($teams[$slug])) {
        $team    = $teams[$slug];
        $stadium = !empty($team['stadium']) && isset($stadiums[$team['stadium']]) ? $stadiums[$team['stadium']] : null;

        $breadcrumbs = [
            ['label' => 'Inicio', 'url' => '/'],
            ['label' => 'Equipos', 'url' => '/equipos'],
            ['label' => $team['name'], 'url' => '/equipos/' . $slug],
        ];

        $teamSchema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'SportsTeam',
            'name'        => $team['name'],
            'sport'       => 'Baseball',
            'foundingDate'=> (string) $team['founded'],
            'url'         => site_url('/equipos/' . $slug),
            'description' => $team['summary'],
        ];
        if ($stadium !== null) {
            $teamSchema['location'] = [
                '@type'   => 'StadiumOrArena',
                'name'    => $stadium['name'],
                'address' => $stadium['city'] . ', República Dominicana',
            ];
        }

        render_view('teams/show.php', [
            'team'        => $team,
            'stadium'     => $stadium,
            'breadcrumbs' => $breadcrumbs,
            'seo'         => [
                'title'       => $team['seo_title'],
                'description' => $team['seo_desc'],
                'canonical'   => site_url('/equipos/' . $slug),
                'schemas'     => [
                    $teamSchema,
                    build_breadcrumb_schema($breadcrumbs),
                    build_faq_schema($team['faqs']),
                ],
            ],
        ]);
        exit;
    }
}

// =============================================================================
// 5. ESTADIOS (/estadios y /estadios/{slug})
// =============================================================================
if ($currentPath === '/estadios') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Estadios', 'url' => '/estadios'],
    ];

    render_view('stadiums/index.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Estadios de Béisbol en República Dominicana (LIDOM) | PelotaDom',
            'description' => 'Guía completa de los 5 estadios oficiales de la LIDOM: Estadio Quisqueya, Estadio Cibao, Tetelo Vargas, Francisco Micheli y Julián Javier.',
            'canonical'   => site_url('/estadios'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if (preg_match('#^/estadios/([a-z0-9-]+)$#', $currentPath, $m)) {
    $slug = $m[1];
    if (isset($stadiums[$slug])) {
        $stadium = $stadiums[$slug];
        $breadcrumbs = [
            ['label' => 'Inicio', 'url' => '/'],
            ['label' => 'Estadios', 'url' => '/estadios'],
            ['label' => $stadium['short_name'], 'url' => '/estadios/' . $slug],
        ];

        $stadiumSchema = [
            '@context'                => 'https://schema.org',
            '@type'                   => 'StadiumOrArena',
            'name'                    => $stadium['name'],
            'description'             => $stadium['summary'],
            'url'                     => site_url('/estadios/' . $slug),
            'address'                 => [
                '@type'           => 'PostalAddress',
                'addressLocality' => $stadium['city'],
                'addressRegion'   => $stadium['province'],
                'addressCountry'  => 'DO',
            ],
        ];

        render_view('stadiums/show.php', [
            'stadium'     => $stadium,
            'breadcrumbs' => $breadcrumbs,
            'seo'         => [
                'title'       => $stadium['seo_title'],
                'description' => $stadium['seo_desc'],
                'canonical'   => site_url('/estadios/' . $slug),
                'schemas'     => [
                    $stadiumSchema,
                    build_breadcrumb_schema($breadcrumbs),
                    build_faq_schema($stadium['faqs']),
                ],
            ],
        ]);
        exit;
    }
}

// =============================================================================
// 6. COMPARADOR INTERACTIVO DE EQUIPOS (/comparar)
// =============================================================================
if ($currentPath === '/comparar') {
    $slugA = (string) ($_GET['a'] ?? 'tigres-del-licey');
    $slugB = (string) ($_GET['b'] ?? 'aguilas-cibaenas');

    if (!isset($teams[$slugA])) {
        $slugA = 'tigres-del-licey';
    }
    if (!isset($teams[$slugB])) {
        $slugB = 'aguilas-cibaenas';
    }

    $teamA = $teams[$slugA];
    $teamB = $teams[$slugB];

    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Comparar equipos', 'url' => '/comparar'],
    ];

    render_view('compare.php', [
        'teamA'       => $teamA,
        'teamB'       => $teamB,
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Comparar Equipos: ' . $teamA['short_name'] . ' vs ' . $teamB['short_name'] . ' | PelotaDom',
            'description' => 'Compara cara a cara títulos, historia, fundación, estadios y palmarés entre ' . $teamA['name'] . ' y ' . $teamB['name'] . ' en PelotaDom.',
            'canonical'   => site_url('/comparar'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

// =============================================================================
// 7. PÁGINAS INSTITUCIONALES Y LEGALES (OBLIGATORIAS PARA ADSENSE)
// =============================================================================
if ($currentPath === '/nosotros') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Nosotros', 'url' => '/nosotros'],
    ];
    render_view('pages/about.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Sobre PelotaDom | Enciclopedia del Béisbol Dominicano',
            'description' => 'Conoce la misión editorial de PelotaDom.com, un portal independiente dedicado a documentar el béisbol dominicano, caribeño e internacional.',
            'canonical'   => site_url('/nosotros'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if ($currentPath === '/contacto') {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }

    $formErrors  = [];
    $formSuccess = false;
    $formData    = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

    if ($method === 'POST') {
        $token    = (string) ($_POST['csrf_token'] ?? '');
        $honeypot = trim((string) ($_POST['website'] ?? ''));

        $formData['name']    = trim((string) ($_POST['name'] ?? ''));
        $formData['email']   = trim((string) ($_POST['email'] ?? ''));
        $formData['subject'] = trim((string) ($_POST['subject'] ?? ''));
        $formData['message'] = trim((string) ($_POST['message'] ?? ''));

        if ($honeypot !== '') {
            $formErrors[] = 'Solicitud rechazada por el filtro antispam.';
        } elseif (!hash_equals($_SESSION['csrf_token'], $token)) {
            $formErrors[] = 'La sesión del formulario expiró. Recarga la página e inténtalo nuevamente.';
        } else {
            if (mb_strlen($formData['name']) < 2) {
                $formErrors[] = 'Por favor escribe tu nombre completo.';
            }
            if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
                $formErrors[] = 'Ingresa un correo electrónico válido.';
            }
            if (mb_strlen($formData['subject']) < 3) {
                $formErrors[] = 'Indica el asunto de tu mensaje.';
            }
            if (mb_strlen($formData['message']) < 15) {
                $formErrors[] = 'El mensaje debe contener al menos 15 caracteres.';
            }

            if (empty($formErrors)) {
                // Aquí puedes conectar PHPMailer / SMTP o guardar en base de datos al desplegar
                $formSuccess = true;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
                $formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
            }
        }
    }

    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Contacto', 'url' => '/contacto'],
    ];

    render_view('pages/contact.php', [
        'breadcrumbs' => $breadcrumbs,
        'csrfToken'   => $_SESSION['csrf_token'],
        'formErrors'  => $formErrors,
        'formSuccess' => $formSuccess,
        'formData'    => $formData,
        'seo'         => [
            'title'       => 'Contacto | PelotaDom.com',
            'description' => 'Ponte en contacto con el equipo editorial de PelotaDom para correcciones de datos, prensa, sugerencias o alianzas comerciales.',
            'canonical'   => site_url('/contacto'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if ($currentPath === '/privacidad') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Política de Privacidad', 'url' => '/privacidad'],
    ];
    render_view('pages/privacy.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Política de Privacidad y Cookies | PelotaDom.com',
            'description' => 'Política de privacidad, uso de cookies y publicidad de terceros (Google AdSense) en PelotaDom.com.',
            'canonical'   => site_url('/privacidad'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if ($currentPath === '/terminos') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Términos de Uso', 'url' => '/terminos'],
    ];
    render_view('pages/terms.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Términos de Uso y Aviso Legal | PelotaDom.com',
            'description' => 'Términos de uso, exención de responsabilidad y propiedad intelectual de PelotaDom.com.',
            'canonical'   => site_url('/terminos'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

// =============================================================================
// 8. ERROR 404 REAL (SIN SOFT-404)
// =============================================================================
http_response_code(404);
render_view('404.php', [
    'seo' => [
        'title'       => 'Página no encontrada (404) | PelotaDom',
        'description' => 'La página solicitada no existe en PelotaDom. Explora nuestros torneos, equipos y estadios de béisbol.',
        'canonical'   => site_url('/'),
        'robots'      => 'noindex, follow',
    ],
]);
