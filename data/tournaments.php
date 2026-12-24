<?php
declare(strict_types=1);

/**
 * Datos estructurados de los 3 torneos principales cubiertos por PelotaDom.com:
 * LIDOM, Serie del Caribe y Clásico Mundial de Béisbol.
 */
return [
    'lidom' => [
        'slug'        => 'lidom',
        'name'        => 'LIDOM — Pelota Invernal Dominicana',
        'short_name'  => 'LIDOM',
        'badge'       => 'República Dominicana',
        'accent'      => '#0b4f9c',
        'founded'     => 1951,
        'season_span' => 'Octubre a Enero',
        'teams_count' => 6,
        'organizer'   => 'Liga de Béisbol Profesional de la República Dominicana',
        'current_champion'      => 'Leones del Escogido (2025-26)',
        'current_champion_slug' => 'leones-del-escogido',
        'most_titles'           => 'Tigres del Licey (24 títulos)',
        'summary'     => 'El circuito profesional de béisbol invernal más competitivo del Caribe, disputado anualmente entre seis franquicias históricas en cinco estadios de la República Dominicana.',
        'seo_title'   => 'LIDOM: Equipos, Campeones, Formato y Estadios | PelotaDom',
        'seo_desc'    => 'Guía completa de la LIDOM (Pelota Invernal Dominicana): los 6 equipos, tabla histórica de campeones, formato de competencia, estadios y datos clave.',
        'history'     => [
            'La Liga de Béisbol Profesional de la República Dominicana (LIDOM) inició su etapa moderna en 1951 con campeonatos de verano y adoptó el calendario otoño-invernal a partir de la temporada 1955-56, coincidiendo con la inauguración del Estadio Quisqueya en Santo Domingo.',
            'Durante más de siete décadas, el circuito ha sido vitrina tanto de futuras estrellas de las Grandes Ligas como de veteranos consolidados, convirtiéndose en el mayor fenómeno deportivo y cultural del país entre octubre y enero.',
            'El equipo campeón de cada temporada representa oficialmente a la República Dominicana en la Serie del Caribe, donde los clubes de la LIDOM lideran el medallero histórico del torneo regional.',
        ],
        'format_intro' => 'El campeonato dominicano se divide en tres etapas diseñadas para premiar la consistencia durante la serie regular y elevar la intensidad en la postemporada.',
        'format_phases' => [
            [
                'name'        => '1. Serie Regular',
                'games'       => '50 juegos por equipo',
                'description' => 'Los 6 equipos se enfrentan todos contra todos (10 partidos frente a cada rival: 5 en casa y 5 en la ruta). Los cuatro mejores récords avanzan a la postemporada; en caso de empate en el cuarto puesto se disputa un juego extra o mini-serie según reglamento vigente.',
            ],
            [
                'name'        => '2. Round Robin (Todos contra Todos)',
                'games'       => '18 juegos por equipo',
                'description' => 'Los 4 clasificados juegan 6 partidos contra cada rival (3 como locales y 3 como visitantes). Antes de iniciar, se celebra el Draft de Reingreso con jugadores disponibles de los dos equipos eliminados.',
            ],
            [
                'name'        => '3. Serie Final',
                'games'       => 'Al mejor de 7 juegos (gana el primero en llegar a 4)',
                'description' => 'Los dos mejores equipos del Round Robin luchan por la Copa de Campeón Nacional y el boleto directo a la Serie del Caribe.',
            ],
        ],
        'tiebreakers' => [
            'Enfrentamiento directo (serie particular) entre los clubes empatados.',
            'Diferencial de carreras o partido de desempate en cancha neutral/sede según la fase.',
            'En el Round Robin y la Serie Final no hay empates definitivos: se disputan juegos decisivos hasta definir a los clasificados y al campeón.',
        ],
        'titles_table' => [
            ['team' => 'Tigres del Licey',     'slug' => 'tigres-del-licey',     'titles' => 24, 'last_title' => '2023-24'],
            ['team' => 'Águilas Cibaeñas',     'slug' => 'aguilas-cibaenas',     'titles' => 22, 'last_title' => '2020-21'],
            ['team' => 'Leones del Escogido',  'slug' => 'leones-del-escogido',  'titles' => 18, 'last_title' => '2025-26'],
            ['team' => 'Estrellas Orientales', 'slug' => 'estrellas-orientales', 'titles' => 3,  'last_title' => '2018-19'],
            ['team' => 'Toros del Este',       'slug' => 'toros-del-este',       'titles' => 3,  'last_title' => '2019-20'],
            ['team' => 'Gigantes del Cibao',   'slug' => 'gigantes-del-cibao',   'titles' => 2,  'last_title' => '2021-22'],
        ],
        'recent_champions' => [
            ['season' => '2025-26', 'champion' => 'Leones del Escogido',  'slug' => 'leones-del-escogido',  'runner_up' => 'Toros del Este',       'series' => '4-1'],
            ['season' => '2024-25', 'champion' => 'Leones del Escogido',  'slug' => 'leones-del-escogido',  'runner_up' => 'Tigres del Licey',     'series' => '4-3'],
            ['season' => '2023-24', 'champion' => 'Tigres del Licey',     'slug' => 'tigres-del-licey',     'runner_up' => 'Estrellas Orientales', 'series' => '4-3'],
            ['season' => '2022-23', 'champion' => 'Tigres del Licey',     'slug' => 'tigres-del-licey',     'runner_up' => 'Estrellas Orientales', 'series' => '4-1'],
            ['season' => '2021-22', 'champion' => 'Gigantes del Cibao',   'slug' => 'gigantes-del-cibao',   'runner_up' => 'Estrellas Orientales', 'series' => '4-1'],
            ['season' => '2020-21', 'champion' => 'Águilas Cibaeñas',     'slug' => 'aguilas-cibaenas',     'runner_up' => 'Gigantes del Cibao',   'series' => '4-3'],
            ['season' => '2019-20', 'champion' => 'Toros del Este',       'slug' => 'toros-del-este',       'runner_up' => 'Tigres del Licey',     'series' => '5-3'],
            ['season' => '2018-19', 'champion' => 'Estrellas Orientales', 'slug' => 'estrellas-orientales', 'runner_up' => 'Toros del Este',       'series' => '5-1'],
            ['season' => '2017-18', 'champion' => 'Águilas Cibaeñas',     'slug' => 'aguilas-cibaenas',     'runner_up' => 'Tigres del Licey',     'series' => '4-3'],
            ['season' => '2016-17', 'champion' => 'Tigres del Licey',     'slug' => 'tigres-del-licey',     'runner_up' => 'Águilas Cibaeñas',     'series' => '5-4'],
        ],
        'faqs' => [
            [
                'q' => '¿Cuántos equipos participan en la LIDOM?',
                'a' => 'Seis franquicias: Tigres del Licey, Águilas Cibaeñas, Leones del Escogido, Estrellas Orientales, Toros del Este y Gigantes del Cibao.',
            ],
            [
                'q' => '¿Qué equipo tiene más campeonatos en la pelota invernal dominicana?',
                'a' => 'Los Tigres del Licey lideran la historia de la LIDOM con 24 campeonatos, seguidos de cerca por las Águilas Cibaeñas con 22 y los Leones del Escogido con 18.',
            ],
            [
                'q' => '¿Cuándo comienza y termina la temporada de la LIDOM?',
                'a' => 'La Serie Regular suele iniciar a mediados de octubre, el Round Robin se juega entre finales de diciembre y mediados de enero, y la Serie Final concluye a finales de enero justo antes de la Serie del Caribe.',
            ],
        ],
    ],

    'serie-del-caribe' => [
        'slug'        => 'serie-del-caribe',
        'name'        => 'Serie del Caribe',
        'short_name'  => 'Serie del Caribe',
        'badge'       => 'Confederación CBPC',
        'accent'      => '#b91c1c',
        'founded'     => 1949,
        'season_span' => 'Primera semana de Febrero',
        'teams_count' => 8,
        'organizer'   => 'Confederación de Béisbol Profesional del Caribe (CBPC)',
        'current_champion'      => 'México — Charros de Jalisco (2026)',
        'current_champion_slug' => 'mexico',
        'most_titles'           => 'República Dominicana (23 títulos)',
        'summary'     => 'El torneo anual de clubes campeones de las ligas invernales de América Latina y el Caribe, con invitados internacionales de alto nivel.',
        'seo_title'   => 'Serie del Caribe: Países, Títulos Históricos y Formato | PelotaDom',
        'seo_desc'    => 'Conoce toda la historia de la Serie del Caribe: selecciones participantes, tabla histórica de títulos por país, campeones recientes y formato del torneo.',
        'history'     => [
            'La Serie del Caribe nació en La Habana en 1949 bajo la iniciativa de empresarios venezolanos y directivos de las ligas profesionales de Cuba, Panamá, Puerto Rico y Venezuela. Esa primera etapa duró hasta 1960.',
            'En 1970 comenzó la segunda etapa con el ingreso histórico de la República Dominicana y posteriormente de México en 1971, consolidando el núcleo moderno de la Confederación de Béisbol Profesional del Caribe (CBPC).',
            'En los últimos años el certamen ha ampliado su alcance invitando a ligas y delegaciones de Colombia, Panamá, Nicaragua, Curazao e incluso Japón, manteniendo a República Dominicana como la máxima potencia histórica con 23 coronas.',
        ],
        'format_intro' => 'El certamen se juega en formato corto e intenso durante 7 a 9 días en una sede rotatoria designada por la CBPC.',
        'format_phases' => [
            [
                'name'        => '1. Ronda Clasificatoria (Todos contra Todos)',
                'games'       => '1 juego contra cada delegación',
                'description' => 'Cada país participa representado por el club campeón de su liga invernal (reforzado con figuras de su circuito). Al concluir la primera vuelta, los cuatro mejores récords avanzan a semifinales.',
            ],
            [
                'name'        => '2. Semifinales Cruzadas',
                'games'       => 'A partido único',
                'description' => 'El 1.º clasificado se enfrenta al 4.º y el 2.º al 3.º. Los ganadores pasan a la Gran Final y los derrotados disputan el tercer lugar.',
            ],
            [
                'name'        => '3. Gran Final',
                'games'       => 'Partido único por el título caribeño',
                'description' => 'Define al campeón anual del Caribe y otorga el trofeo oficial de la CBPC.',
            ],
        ],
        'tiebreakers' => [
            'Resultado del enfrentamiento directo entre los equipos empatados.',
            'Fórmula TQB (Team Quality Balance: carreras anotadas por entrada a la ofensiva menos carreras permitidas por entrada a la defensiva).',
            'ER-TQB (balance usando únicamente carreras limpias) y promedio de bateo colectivo en caso de persistir la igualdad.',
        ],
        'titles_table' => [
            ['team' => 'República Dominicana', 'slug' => 'republica-dominicana', 'titles' => 23, 'last_title' => '2025'],
            ['team' => 'Puerto Rico',          'slug' => 'puerto-rico',          'titles' => 16, 'last_title' => '2018'],
            ['team' => 'México',               'slug' => 'mexico',               'titles' => 10, 'last_title' => '2026'],
            ['team' => 'Cuba',                 'slug' => 'cuba',                 'titles' => 8,  'last_title' => '2015'],
            ['team' => 'Venezuela',            'slug' => 'venezuela',            'titles' => 8,  'last_title' => '2024'],
            ['team' => 'Panamá',               'slug' => 'panama',               'titles' => 2,  'last_title' => '2019'],
            ['team' => 'Colombia',             'slug' => 'colombia',             'titles' => 1,  'last_title' => '2022'],
        ],
        'recent_champions' => [
            ['season' => '2026 (Jalisco)',    'champion' => 'México (Charros de Jalisco)',           'slug' => 'mexico',               'runner_up' => 'México Verde (Tomateros)', 'series' => '12-11 (10 inn.)'],
            ['season' => '2025 (Mexicali)',   'champion' => 'Rep. Dominicana (Leones del Escogido)', 'slug' => 'republica-dominicana', 'runner_up' => 'México (Charros)',         'series' => '1-0'],
            ['season' => '2024 (Miami)',      'champion' => 'Venezuela (Tiburones de La Guaira)',    'slug' => 'venezuela',            'runner_up' => 'Rep. Dominicana (Licey)',  'series' => '3-0'],
            ['season' => '2023 (Caracas)',    'champion' => 'Rep. Dominicana (Tigres del Licey)',    'slug' => 'republica-dominicana', 'runner_up' => 'Venezuela (Leones)',       'series' => '3-0'],
            ['season' => '2022 (Sto. Dgo.)',  'champion' => 'Colombia (Caimanes de Barranquilla)',   'slug' => 'colombia',             'runner_up' => 'Rep. Dominicana (Gigantes)','series' => '4-1'],
            ['season' => '2021 (Mazatlán)',   'champion' => 'Rep. Dominicana (Águilas Cibaeñas)',    'slug' => 'republica-dominicana', 'runner_up' => 'Puerto Rico (Criollos)',   'series' => '4-1'],
            ['season' => '2020 (San Juan)',   'champion' => 'Rep. Dominicana (Toros del Este)',      'slug' => 'republica-dominicana', 'runner_up' => 'Venezuela (Cardenales)',   'series' => '9-3'],
            ['season' => '2019 (Panamá)',     'champion' => 'Panamá (Toros de Herrera)',             'slug' => 'panama',               'runner_up' => 'Cuba (Leñadores)',         'series' => '3-1'],
        ],
        'faqs' => [
            [
                'q' => '¿Qué país ha ganado más Series del Caribe?',
                'a' => 'República Dominicana es el líder absoluto con 23 campeonatos, seguida por Puerto Rico (16) y México (10).',
            ],
            [
                'q' => '¿Cuál es el club con más títulos individuales en la Serie del Caribe?',
                'a' => 'Los Tigres del Licey de la República Dominicana lideran entre todos los clubes con 11 coronas caribeñas.',
            ],
            [
                'q' => '¿Cómo clasifican los equipos a la Serie del Caribe?',
                'a' => 'Cada liga miembro envía al club campeón de su torneo invernal (LIDOM, LMP, LVBP, LBPRC) y la CBPC extiende invitaciones a otras ligas regionales o internacionales.',
            ],
        ],
    ],

    'clasico-mundial' => [
        'slug'        => 'clasico-mundial',
        'name'        => 'Clásico Mundial de Béisbol',
        'short_name'  => 'Clásico Mundial',
        'badge'       => 'Torneo Global WBSC / MLB',
        'accent'      => '#047857',
        'founded'     => 2006,
        'season_span' => 'Marzo (cada 3–4 años)',
        'teams_count' => 20,
        'organizer'   => 'World Baseball Classic, Inc. (MLB / MLBPA / WBSC)',
        'current_champion'      => 'Venezuela (2026)',
        'current_champion_slug' => 'venezuela',
        'most_titles'           => 'Japón (3 títulos)',
        'summary'     => 'La máxima cita internacional de selecciones nacionales de béisbol, reuniendo a las principales superestrellas de MLB, NPB, KBO y ligas del Caribe.',
        'seo_title'   => 'Clásico Mundial de Béisbol: Selecciones, Campeones y Formato | PelotaDom',
        'seo_desc'    => 'Guía enciclopédica del Clásico Mundial de Béisbol (WBC): selecciones destacadas, historial de campeones hasta 2026, reglas de pitcheo y formato.',
        'history'     => [
            'El Clásico Mundial de Béisbol (World Baseball Classic) se inauguró en marzo de 2006 como la primera competencia internacional avalada por la WBSC con participación abierta de jugadores activos de las Grandes Ligas.',
            'Japón dominó las dos primeras ediciones (2006 y 2009) y recuperó la corona en 2023. República Dominicana firmó en 2013 la única campaña invicta (8-0) en la historia del certamen, Estados Unidos triunfó en 2017 y Venezuela conquistó su primer título histórico en 2026 venciendo 3-2 a Estados Unidos en Miami.',
            'Con 20 selecciones divididas en cuatro sedes globales durante la primera ronda, el Clásico Mundial es hoy el evento de mayor audiencia televisiva del béisbol internacional.',
        ],
        'format_intro' => 'El torneo reúne a 20 selecciones nacionales distribuidas en cuatro grupos de cinco equipos, con reglas especiales de protección para los lanzadores al disputarse en plena pretemporada.',
        'format_phases' => [
            [
                'name'        => '1. Fase de Grupos (Pools A, B, C y D)',
                'games'       => '4 juegos por selección (formato todos contra todos)',
                'description' => 'Los 20 países se dividen en 4 grupos en sedes internacionales. Los dos mejores de cada grupo (8 selecciones en total) clasifican a cuartos de final.',
            ],
            [
                'name'        => '2. Cuartos de Final',
                'games'       => 'Eliminación directa a un partido',
                'description' => 'Cruces entre los dos mejores del Grupo A vs. Grupo B y Grupo C vs. Grupo D. Los 4 ganadores viajan a la sede final.',
            ],
            [
                'name'        => '3. Semifinales y Gran Final',
                'games'       => 'Eliminación directa',
                'description' => 'Partidos únicos que coronan al campeón mundial de selecciones y definen el podio del certamen.',
            ],
        ],
        'tiebreakers' => [
            'Límites de lanzamientos estrictos por fase (65 en primera ronda, 80 en cuartos, 95 en semifinales y final) y días obligatorios de descanso.',
            'Regla de nocaut (mercy rule) en fase de grupos si un equipo lidera por 15 carreras tras 5 entradas o 10 carreras tras 7 entradas.',
            'Desempate por enfrentamiento directo y menor cociente de carreras permitidas por outs defensivos registrados.',
        ],
        'titles_table' => [
            ['team' => 'Japón',                'slug' => 'japon',                'titles' => 3, 'last_title' => '2023'],
            ['team' => 'República Dominicana', 'slug' => 'republica-dominicana', 'titles' => 1, 'last_title' => '2013'],
            ['team' => 'Estados Unidos',       'slug' => 'estados-unidos',       'titles' => 1, 'last_title' => '2017'],
            ['team' => 'Venezuela',            'slug' => 'venezuela',            'titles' => 1, 'last_title' => '2026'],
        ],
        'recent_champions' => [
            ['season' => '2026 (Miami)',      'champion' => 'Venezuela',            'slug' => 'venezuela',            'runner_up' => 'Estados Unidos', 'series' => '3-2'],
            ['season' => '2023 (Miami)',      'champion' => 'Japón',                'slug' => 'japon',                'runner_up' => 'Estados Unidos', 'series' => '3-2'],
            ['season' => '2017 (Los Ángeles)','champion' => 'Estados Unidos',       'slug' => 'estados-unidos',       'runner_up' => 'Puerto Rico',    'series' => '8-0'],
            ['season' => '2013 (S. Francisco)','champion'=> 'República Dominicana', 'slug' => 'republica-dominicana', 'runner_up' => 'Puerto Rico',    'series' => '3-0'],
            ['season' => '2009 (Los Ángeles)','champion' => 'Japón',                'slug' => 'japon',                'runner_up' => 'Corea del Sur',  'series' => '5-3 (10 inn.)'],
            ['season' => '2006 (San Diego)',  'champion' => 'Japón',                'slug' => 'japon',                'runner_up' => 'Cuba',           'series' => '10-6'],
        ],
        'faqs' => [
            [
                'q' => '¿Quién es el actual campeón del Clásico Mundial de Béisbol?',
                'a' => 'Venezuela ganó la edición 2026 al derrotar 3-2 a Estados Unidos en el loanDepot Park de Miami, con Maikel García como Jugador Más Valioso.',
            ],
            [
                'q' => '¿Cuántas veces ha ganado República Dominicana el Clásico Mundial?',
                'a' => 'República Dominicana posee 1 campeonato mundial, conseguido de manera invicta (8-0) en 2013, y finalizó en el tercer lugar en 2026.',
            ],
            [
                'q' => '¿Por qué existen límites de lanzamientos en el Clásico Mundial?',
                'a' => 'Como el torneo se celebra en marzo, durante el entrenamiento primaveral, los topes de pitcheos protegen la salud del brazo de los lanzadores de ligas mayores y profesionales.',
            ],
        ],
    ],
];
