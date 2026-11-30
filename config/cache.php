<?php

/**
 * Cache da plataforma (file store `platform`).
 *
 * NÃO cachear (sempre fresco — senão quebra saldo/estoque/anúncio):
 *   - marketplace (itens, personagens, buy/sell/ads)
 *   - moedas / WCoin / Cash / saldo do painel
 *   - vault / baú / warehouse
 *   - checkout shop / combo / roulette gasto
 *   - auth, sessão, tickets, admin writes
 *
 * TTL em minutos. Desliga um bucket com enabled => false.
 */
return [
    'enabled' => true,

    'buckets' => [
        // Página /rankings/{slug}
        'rankings' => [
            'enabled' => true,
            'ttl'     => 5,
        ],

        // Hall of fame na home (home_stats + events)
        'home_rankings' => [
            'enabled' => true,
            'ttl'     => 5,
        ],

        // Top por classe na home
        'top_class' => [
            'enabled' => true,
            'ttl'     => 10,
        ],

        // Lista de jogadores online (web + admin)
        'players_online' => [
            'enabled' => true,
            'ttl'     => 1,
        ],

        // Sidebar staff
        'staffs' => [
            'enabled' => true,
            'ttl'     => 1,
        ],

        // Contador online por servidor (sidebar)
        'accounts_online' => [
            'enabled' => true,
            'ttl'     => 1,
        ],

        // Dono do castelo na home
        'castle_siege' => [
            'enabled' => true,
            'ttl'     => 5,
        ],

        // Contadores do dashboard admin
        'admin_dashboard' => [
            'enabled' => true,
            'ttl'     => 2,
        ],

        // Perfil público char/guild (/profile/...)
        'profile' => [
            'enabled' => true,
            'ttl'     => 3,
        ],

        // Lista de personagens em /user/info (sem Inventory; moedas NÃO entram)
        'user_info' => [
            'enabled' => true,
            'ttl'     => 3,
        ],

        // Guia do Jogo (nav, busca, índice público)
        'guide' => [
            'enabled' => true,
            'ttl'     => 10,
        ],
    ],
];
