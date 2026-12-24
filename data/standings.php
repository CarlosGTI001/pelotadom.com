<?php
declare(strict_types=1);

/**
 * Tablas de posiciones por torneo y etapa.
 * Estructura preparada para sustituirse por consultas MySQL/API en la Fase 2.
 */
return [
    'lidom' => [
        'season'       => '2026-27',
        'active_round' => 'Round Robin (Inicio: 27 Dic 2026)',
        'updated_at'   => '2026-12-23',
        'rounds'       => [
            [
                'key'      => 'round-robin',
                'title'    => 'Round Robin 2026-27 (Todos contra Todos)',
                'subtitle' => 'Los 4 equipos clasificados inician en 0-0 el domingo 27 de diciembre (18 juegos por equipo).',
                'rows'     => [
                    ['team' => 'estrellas-orientales', 'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Clasificado'],
                    ['team' => 'tigres-del-licey',     'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Clasificado'],
                    ['team' => 'leones-del-escogido',  'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Clasificado'],
                    ['team' => 'aguilas-cibaenas',     'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Clasificado'],
                ],
            ],
            [
                'key'      => 'serie-regular',
                'title'    => 'Serie Regular 2026-27 (Tabla Final)',
                'subtitle' => '50 partidos disputados por franquicia. Los 4 mejores avanzaron al Round Robin.',
                'rows'     => [
                    ['team' => 'estrellas-orientales', 'w' => 30, 'l' => 20, 'pct' => '.600', 'gb' => '—',    'home' => '17-8',  'away' => '13-12', 'streak' => 'G2', 'status' => 'Clasificado'],
                    ['team' => 'tigres-del-licey',     'w' => 27, 'l' => 23, 'pct' => '.540', 'gb' => '3.0',  'home' => '15-10', 'away' => '12-13', 'streak' => 'G1', 'status' => 'Clasificado'],
                    ['team' => 'leones-del-escogido',  'w' => 27, 'l' => 23, 'pct' => '.540', 'gb' => '3.0',  'home' => '14-11', 'away' => '13-12', 'streak' => 'P1', 'status' => 'Clasificado'],
                    ['team' => 'aguilas-cibaenas',     'w' => 24, 'l' => 26, 'pct' => '.480', 'gb' => '6.0',  'home' => '14-11', 'away' => '10-15', 'streak' => 'G1', 'status' => 'Clasificado'],
                    ['team' => 'gigantes-del-cibao',   'w' => 22, 'l' => 28, 'pct' => '.440', 'gb' => '8.0',  'home' => '12-13', 'away' => '10-15', 'streak' => 'P2', 'status' => 'Eliminado'],
                    ['team' => 'toros-del-este',       'w' => 20, 'l' => 30, 'pct' => '.400', 'gb' => '10.0', 'home' => '11-14', 'away' => '9-16',  'streak' => 'P1', 'status' => 'Eliminado'],
                ],
            ],
        ],
    ],

    'serie-del-caribe' => [
        'season'       => '2027',
        'active_round' => 'Ronda Clasificatoria (Febrero 2027)',
        'updated_at'   => '2026-12-23',
        'rounds'       => [
            [
                'key'      => 'clasificatoria-2027',
                'title'    => 'Serie del Caribe 2027 — Ronda Clasificatoria',
                'subtitle' => 'Tabla previa al inicio del torneo caribeño en febrero de 2027.',
                'rows'     => [
                    ['team' => 'republica-dominicana', 'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Participante'],
                    ['team' => 'mexico',               'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Participante'],
                    ['team' => 'puerto-rico',          'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Participante'],
                    ['team' => 'venezuela',            'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Participante'],
                    ['team' => 'panama',               'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Invitado'],
                    ['team' => 'colombia',             'w' => 0, 'l' => 0, 'pct' => '.000', 'gb' => '—', 'home' => '0-0', 'away' => '0-0', 'streak' => '—', 'status' => 'Invitado'],
                ],
            ],
        ],
    ],

    'clasico-mundial' => [
        'season'       => '2026',
        'active_round' => 'Clasificación Final 2026',
        'updated_at'   => '2026-03-17',
        'rounds'       => [
            [
                'key'      => 'podio-2026',
                'title'    => 'Clásico Mundial de Béisbol 2026 — Posiciones Finales (Top 6)',
                'subtitle' => 'Clasificación final tras la Gran Final disputada el 17 de marzo de 2026 en Miami.',
                'rows'     => [
                    ['team' => 'venezuela',            'w' => 6, 'l' => 1, 'pct' => '.857', 'gb' => '—',   'home' => '4-0', 'away' => '2-1', 'streak' => 'G4', 'status' => 'Campeón'],
                    ['team' => 'estados-unidos',       'w' => 5, 'l' => 2, 'pct' => '.714', 'gb' => '1.0', 'home' => '3-1', 'away' => '2-1', 'streak' => 'P1', 'status' => 'Subcampeón'],
                    ['team' => 'republica-dominicana', 'w' => 5, 'l' => 1, 'pct' => '.833', 'gb' => '0.5', 'home' => '3-0', 'away' => '2-1', 'streak' => 'P1', 'status' => '3.er Lugar'],
                    ['team' => 'italia',               'w' => 4, 'l' => 2, 'pct' => '.667', 'gb' => '1.5', 'home' => '2-1', 'away' => '2-1', 'streak' => 'P1', 'status' => '4.º Lugar'],
                    ['team' => 'japon',                'w' => 4, 'l' => 1, 'pct' => '.800', 'gb' => '1.0', 'home' => '4-0', 'away' => '0-1', 'streak' => 'P1', 'status' => 'Cuartos'],
                    ['team' => 'puerto-rico',          'w' => 3, 'l' => 2, 'pct' => '.600', 'gb' => '2.0', 'home' => '2-1', 'away' => '1-1', 'streak' => 'P1', 'status' => 'Cuartos'],
                ],
            ],
        ],
    ],
];
