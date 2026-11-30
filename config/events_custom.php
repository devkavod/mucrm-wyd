<?php

/**
 * Campeões dos eventos customizados exibidos na home (Dupla PvP, Trio PvP e Battle Guild).
 *
 * active     = exibe o card do evento na home
 * characters = nomes dos personagens campeões (Dupla = 2, Trio = 3); vazio = "Aguardando campeão"
 * guild      = nome da guild campeã (Battle Guild); vazio = "Aguardando campeão"
 */

return [
    'dupla' => [
        'active'     => true,
        'title'      => 'Dupla PvP',
        'mode'       => 'Arena 2x2',
        'size'       => 2,
        'characters' => ['MagoX', 'LevelUP'],
    ],
    'trio' => [
        'active'     => true,
        'title'      => 'Trio PvP',
        'mode'       => 'Arena 3x3',
        'size'       => 3,
        'characters' => ['MagoX', 'LevelUP', 'DLCorno'],
    ],
    'battle' => [
        'active' => true,
        'title'  => 'Battle Guild',
        'mode'   => 'Guild contra guild',
        'guild'  => 'MUCRM',
    ],
];
