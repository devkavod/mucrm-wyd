<?php

/**
 * Rankings config.
 * Home: home_stats + home_stats_events
 * Page /ranking/{slug}: geral_stats (slug = URL, e.g. /ranking/kefra)
 * WYD tables: characteres, guilds
 */

return [
    'home_stats' => [
        'enable' => true,
        'limit' => 5,
        'style' => 'compact',
        'rankings' => [
            [
                'title' => 'Level',
                'table' => 'characteres',
                'column' => 'level',
                'tag' => 'Level',
            ],
            [
                'title' => 'Frags',
                'table' => 'characteres',
                'column' => 'frags',
                'tag' => 'Frags',
            ],
            [
                'title' => 'Kefra',
                'table' => 'characteres',
                'column' => 'kefra_frag',
                'tag' => 'Kefra',
            ],
            [
                'title' => 'Guildas',
                'table' => 'guilds',
                'column' => 'fame',
                'tag' => 'Fama',
            ],
        ],
    ],
    'home_stats_events' => [
        'enable' => true,
        'limit' => 5,
        'style' => 'compact',
        'rankings' => [
            [
                'title' => 'Arena',
                'table' => 'characteres',
                'column' => 'arena_kill',
                'tag' => 'Arena',
            ],
            [
                'title' => 'Verid',
                'table' => 'characteres',
                'column' => 'verid_frag',
                'tag' => 'Verid',
            ],
            [
                'title' => 'Sombra',
                'table' => 'characteres',
                'column' => 'darkshadow_frag',
                'tag' => 'Sombra',
            ],
        ],
    ],
    'geral_stats' => [
        'enable' => true,
        'limit' => 50,
        'style' => 'table',
        'rankings' => [
            [
                'title' => 'Level',
                'table' => 'characteres',
                'column' => 'level',
                'tag' => 'Level',
                'slug' => 'level',
            ],
            [
                'title' => 'Frags',
                'table' => 'characteres',
                'column' => 'frags',
                'tag' => 'Frags',
                'slug' => 'frags',
            ],
            [
                'title' => 'Arena',
                'table' => 'characteres',
                'column' => 'arena_kill',
                'tag' => 'Arena',
                'slug' => 'arena',
            ],
            [
                'title' => 'Kefra',
                'table' => 'characteres',
                'column' => 'kefra_frag',
                'tag' => 'Kefra',
                'slug' => 'kefra',
            ],
            [
                'title' => 'Verid',
                'table' => 'characteres',
                'column' => 'verid_frag',
                'tag' => 'Verid',
                'slug' => 'verid',
            ],
            [
                'title' => 'Sombra',
                'table' => 'characteres',
                'column' => 'darkshadow_frag',
                'tag' => 'Sombra',
                'slug' => 'sombra',
            ],
            [
                'title' => 'Guildas',
                'table' => 'guilds',
                'column' => 'fame',
                'tag' => 'Fama',
                'slug' => 'guildas',
            ],
        ],
    ],
];
