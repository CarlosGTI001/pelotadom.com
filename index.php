<?php
declare(strict_types=1);

/**
 * Front Controller & Router de PelotaDom.com
 * Centraliza todas las rutas limpias (posiciones, calendario, resultados, partidos,
 * equipos, estadios, comparador, JSON API), valida entidades y garantiza HTTP 404 reales.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config      = require __DIR__ . '/config/app.php';
$tournaments = require __DIR__ . '/data/tournaments.php';
$stadiums    = require __DIR__ . '/data/stadiums.php';
$teams       = require __DIR__ . '/data/teams.php';
$standings   = require __DIR__ . '/data/standings.php';
$games       = require __DIR__ . '/data/games.php';
$rosters     = require __DIR__ . '/data/rosters.php';

require __DIR__ . '/includes/helpers.php';

// Normalizar ruta solicitada
$requestUri  = $_SERVER['REQUEST_URI'] ?? '/';
$rawPath     = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$currentPath = ($rawPath === '/') ? '/' : rtrim($rawPath, '/');
$method      = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// =============================================================================
// 1. SITEMAP XML DINÁMICO (/sitemap.xml) Y API JSON (/api/games)
// =============================================================================
if ($currentPath === '/sitemap.xml') {
    require __DIR__ . '/views/sitemap.php';
    exit;
}

if ($currentPath === '/api/games') {
    header('Content-Type: application/json; charset=utf-8');
    $tFilter = trim((string) ($_GET['torneo'] ?? ''));
    $sFilter = trim((string) ($_GET['estado'] ?? ''));

    $result = array_values(array_filter($games, static function (array $g) use ($tFilter, $sFilter): bool {
        if ($tFilter !== '' && $g['tournament'] !== $tFilter) {
            return false;
        }
        if ($sFilter !== '' && $g['status'] !== $sFilter) {
            return false;
        }
        return true;
    }));

    echo json_encode([
        'source' => 'pelotadom.com',
        'count'  => count($result),
        'games'  => $result,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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
            'title'       => 'PelotaDom: Pelota Invernal LIDOM, Posiciones, Calendario, Resultados y Equipos',
            'description' => 'Sigue la pelota invernal dominicana (LIDOM), Serie del Caribe y Clásico Mundial: tabla de posiciones, calendario de juegos, resultados, equipos y estadios.',
            'canonical'   => site_url('/'),
            'schemas'     => $homeSchemas,
        ],
    ]);
    exit;
}

// =============================================================================
// 3. TORNEOS (/torneos, /torneos/{slug}, /posiciones, /calendario, /resultados, /equipos, /campeones, /formato)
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
            'description' => 'Directorio completo de torneos en PelotaDom: LIDOM, Serie del Caribe y Clásico Mundial con posiciones, calendario, resultados, equipos y campeones.',
            'canonical'   => site_url('/torneos'),
            'schemas'     => [build_breadcrumb_schema($breadcrumbs)],
        ],
    ]);
    exit;
}

if (preg_match('#^/torneos/([a-z0-9-]+)(?:/(posiciones|calendario|resultados|equipos|campeones|formato))?$#', $currentPath, $m)) {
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
                'upcomingGames'   => get_games_by_tournament($slug, 'scheduled'),
                'recentGames'     => get_games_by_tournament($slug, 'final'),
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

        if ($subtab === 'posiciones') {
            $breadcrumbs[] = ['label' => 'Posiciones', 'url' => '/torneos/' . $slug . '/posiciones'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            render_view('tournaments/standings.php', [
                'tournament'      => $tournament,
                'standingData'    => $standings[$slug] ?? null,
                'activeTab'       => 'posiciones',
                'breadcrumbs'     => $breadcrumbs,
                'seo'             => [
                    'title'       => 'Tabla de Posiciones ' . $tournament['short_name'] . ' | PelotaDom',
                    'description' => 'Consulta la tabla de posiciones actualizada de ' . $tournament['name'] . ': juegos ganados, perdidos, porcentaje, diferencia, casa y ruta.',
                    'canonical'   => site_url('/torneos/' . $slug . '/posiciones'),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }

        if ($subtab === 'calendario') {
            $breadcrumbs[] = ['label' => 'Calendario', 'url' => '/torneos/' . $slug . '/calendario'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            $scheduled     = get_games_by_tournament($slug, 'scheduled');
            $filterTeam    = (string) ($_GET['equipo'] ?? '');
            $filterMonth   = (string) ($_GET['mes'] ?? '');

            render_view('tournaments/calendar.php', [
                'tournament'      => $tournament,
                'tournamentTeams' => $tournamentTeams,
                'scheduledGames'  => $scheduled,
                'filterTeam'      => $filterTeam,
                'filterMonth'     => $filterMonth,
                'activeTab'       => 'calendario',
                'breadcrumbs'     => $breadcrumbs,
                'seo'             => [
                    'title'       => 'Calendario ' . $tournament['short_name'] . ': Próximos Juegos y Horarios | PelotaDom',
                    'description' => 'Revisa el calendario de partidos de ' . $tournament['name'] . ' por fecha, equipo y mes, con horarios y estadios.',
                    'canonical'   => site_url('/torneos/' . $slug . '/calendario'),
                    'schemas'     => $schemas,
                ],
            ]);
            exit;
        }

        if ($subtab === 'resultados') {
            $breadcrumbs[] = ['label' => 'Resultados', 'url' => '/torneos/' . $slug . '/resultados'];
            $schemas[]     = build_breadcrumb_schema($breadcrumbs);
            render_view('tournaments/results.php', [
                'tournament'      => $tournament,
                'finalGames'      => get_games_by_tournament($slug, 'final'),
                'activeTab'       => 'resultados',
                'breadcrumbs'     => $breadcrumbs,
                'seo'             => [
                    'title'       => 'Resultados ' . $tournament['short_name'] . ': Marcadores y Jugadas | PelotaDom',
                    'description' => 'Consulta los resultados anteriores de ' . $tournament['name'] . ', marcadores finales, pizarra por entradas y lanzadores ganadores.',
                    'canonical'   => site_url('/torneos/' . $slug . '/resultados'),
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
// 4. DETALLE DE PARTIDO (/partidos/{id}) — GAME CENTER CON SEO PROPIO
// =============================================================================
if (preg_match('#^/partidos/(\d+)$#', $currentPath, $m)) {
    $gameId = (int) $m[1];
    if (isset($games[$gameId])) {
        $game       = $games[$gameId];
        $tournament = $tournaments[$game['tournament']];
        $awayTeam   = $teams[$game['away']];
        $homeTeam   = $teams[$game['home']];
        $stadium    = (!empty($game['stadium']) && isset($stadiums[$game['stadium']])) ? $stadiums[$game['stadium']] : null;

        $breadcrumbs = [
            ['label' => 'Inicio', 'url' => '/'],
            ['label' => $tournament['short_name'], 'url' => '/torneos/' . $tournament['slug']],
            ['label' => $awayTeam['short_name'] . ' vs ' . $homeTeam['short_name'], 'url' => '/partidos/' . $gameId],
        ];

        $scorePart = ($game['status'] === 'final')
            ? ' (' . $game['away_score'] . '-' . $game['home_score'] . ')'
            : ' (' . format_es_date($game['date']) . ')';

        $eventSchema = [
            '@context'  => 'https://schema.org',
            '@type'     => 'SportsEvent',
            'name'      => $awayTeam['name'] . ' vs ' . $homeTeam['name'] . ' — ' . $tournament['short_name'],
            'startDate' => $game['date'],
            'location'  => [
                '@type' => 'Place',
                'name'  => $game['venue_label'],
            ],
            'homeTeam'  => ['@type' => 'SportsTeam', 'name' => $homeTeam['name']],
            'awayTeam'  => ['@type' => 'SportsTeam', 'name' => $awayTeam['name']],
        ];

        render_view('games/show.php', [
            'game'         => $game,
            'tournament'   => $tournament,
            'awayTeam'     => $awayTeam,
            'homeTeam'     => $homeTeam,
            'stadium'      => $stadium,
            'siblingGames' => get_sibling_games($game),
            'breadcrumbs'  => $breadcrumbs,
            'seo'          => [
                'title'       => $awayTeam['short_name'] . ' vs ' . $homeTeam['short_name'] . $scorePart . ' — ' . $tournament['short_name'] . ' | PelotaDom',
                'description' => 'Pizarra por entradas, lanzadores y jugada por jugada de ' . $awayTeam['name'] . ' vs ' . $homeTeam['name'] . ' en ' . $tournament['name'] . '.',
                'canonical'   => site_url('/partidos/' . $gameId),
                'schemas'     => [$eventSchema, build_breadcrumb_schema($breadcrumbs)],
            ],
        ]);
        exit;
    }
}

// =============================================================================
// 5. EQUIPOS (/equipos y /equipos/{slug})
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
            'team'             => $team,
            'stadium'          => $stadium,
            'teamRoster'       => $rosters[$slug] ?? [],
            'teamUpcoming'     => get_games_by_team($slug, 'scheduled'),
            'teamResults'      => get_games_by_team($slug, 'final'),
            'standingSnapshot' => get_team_standing_snapshot($slug),
            'breadcrumbs'      => $breadcrumbs,
            'seo'              => [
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
// 6. ESTADIOS (/estadios y /estadios/{slug})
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
// 7. COMPARADOR INTERACTIVO DE EQUIPOS (/comparar)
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
// 8. PÁGINAS INSTITUCIONALES Y LEGALES (OBLIGATORIAS PARA ADSENSE)
// =============================================================================
if ($currentPath === '/nosotros') {
    $breadcrumbs = [
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Nosotros', 'url' => '/nosotros'],
    ];
    render_view('pages/about.php', [
        'breadcrumbs' => $breadcrumbs,
        'seo'         => [
            'title'       => 'Sobre PelotaDom | Béisbol Dominicano e Internacional',
            'description' => 'Conoce la misión editorial de PelotaDom.com, portal independiente de pelota invernal LIDOM, Serie del Caribe y Clásico Mundial.',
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
// 9. ERROR 404 REAL (SIN SOFT-404)
// =============================================================================
http_response_code(404);
render_view('404.php', [
    'seo' => [
        'title'       => 'Página no encontrada (404) | PelotaDom',
        'description' => 'La página solicitada no existe en PelotaDom. Explora nuestros torneos, posiciones, calendario, equipos y estadios.',
        'canonical'   => site_url('/'),
        'robots'      => 'noindex, follow',
    ],
]);
