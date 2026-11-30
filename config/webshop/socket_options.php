<?php

/**
 *   Para traduzir/renomear seeds (Fire, Water…) ou ajustar valores
 *   e bônus de combinação que aparecem no tooltip.
 *
 * COMO CONFIGURAR
 *   seeds  → lista de seeds por índice
 *     type / element / name / values[0..4] (níveis 1..5 da sphere)
 *   bonus  → bônus quando a combinação de elementos casa
 *     name, value, min_sec, max_sec, req_elements
 *
 * ARQUIVOS RELACIONADOS
 *   socket_items.php — quais itens têm socket e o máximo de slots
 *
 * REFERÊNCIA NO GAMESERVER
 *   SocketItemOption.txt / IGC_SocketOption.xml
 * ============================================================================
 */

return  [
    'seeds' => [
        0 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Add Damage By Level',
            'values'  => [
                0 => 20,
                1 => 19,
                2 => 18,
                3 => 17,
                4 => 14,
            ],
        ],
        1 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Add Speed',
            'values'  => [
                0 => 7,
                1 => 8,
                2 => 9,
                3 => 10,
                4 => 11,
            ],
        ],
        2 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Add Min Damage',
            'values'  => [
                0 => 30,
                1 => 32,
                2 => 35,
                3 => 40,
                4 => 50,
            ],
        ],
        3 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Add Max Damage',
            'values'  => [
                0 => 20,
                1 => 22,
                2 => 25,
                3 => 30,
                4 => 35,
            ],
        ],
        4 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Add Damage',
            'values'  => [
                0 => 20,
                1 => 22,
                2 => 25,
                3 => 30,
                4 => 35,
            ],
        ],
        5 => [
            'type'    => 'Fire',
            'element' => 1,
            'name'    => 'Sub BP Consumption Rate',
            'values'  => [
                0 => 40,
                1 => 41,
                2 => 42,
                3 => 43,
                4 => 44,
            ],
        ],
        10 => [
            'type'    => 'Water',
            'element' => 2,
            'name'    => 'Mul Defense Success Rate',
            'values'  => [
                0 => 10,
                1 => 11,
                2 => 12,
                3 => 13,
                4 => 14,
            ],
        ],
        11 => [
            'type'    => 'Water',
            'element' => 2,
            'name'    => 'Add Defense',
            'values'  => [
                0 => 30,
                1 => 33,
                2 => 36,
                3 => 39,
                4 => 42,
            ],
        ],
        12 => [
            'type'    => 'Water',
            'element' => 2,
            'name'    => 'Add Shield Damage Reduction',
            'values'  => [
                0 => 1,
                1 => 2,
                2 => 3,
                3 => 4,
                4 => 5,
            ],
        ],
        13 => [
            'type'    => 'Water',
            'element' => 2,
            'name'    => 'Add Damage Reduction',
            'values'  => [
                0 => 4,
                1 => 5,
                2 => 6,
                3 => 7,
                4 => 8,
            ],
        ],
        14 => [
            'type'    => 'Water',
            'element' => 2,
            'name'    => 'Add Damage Reflect',
            'values'  => [
                0 => 5,
                1 => 6,
                2 => 7,
                3 => 8,
                4 => 9,
            ],
        ],
        16 => [
            'type'    => 'Ice',
            'element' => 3,
            'name'    => 'Add Hunt HP',
            'values'  => [
                0 => 8,
                1 => 7,
                2 => 6,
                3 => 5,
                4 => 4,
            ],
        ],
        17 => [
            'type'    => 'Ice',
            'element' => 3,
            'name'    => 'Add Hunt MP',
            'values'  => [
                0 => 8,
                1 => 7,
                2 => 6,
                3 => 5,
                4 => 4,
            ],
        ],
        18 => [
            'type'    => 'Ice',
            'element' => 3,
            'name'    => 'Add Magic Damage',
            'values'  => [
                0 => 37,
                1 => 40,
                2 => 45,
                3 => 50,
                4 => 60,
            ],
        ],
        19 => [
            'type'    => 'Ice',
            'element' => 3,
            'name'    => 'Mul Attack Success Rate',
            'values'  => [
                0 => 25,
                1 => 27,
                2 => 30,
                3 => 35,
                4 => 40,
            ],
        ],
        20 => [
            'type'    => 'Ice',
            'element' => 3,
            'name'    => 'Add Item Durability Rate',
            'values'  => [
                0 => 30,
                1 => 32,
                2 => 34,
                3 => 36,
                4 => 38,
            ],
        ],
        21 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Add HP Recovery Rate',
            'values'  => [
                0 => 8,
                1 => 10,
                2 => 13,
                3 => 16,
                4 => 20,
            ],
        ],
        22 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Mul Max HP',
            'values'  => [
                0 => 4,
                1 => 5,
                2 => 6,
                3 => 7,
                4 => 8,
            ],
        ],
        23 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Mul Max MP',
            'values'  => [
                0 => 4,
                1 => 5,
                2 => 6,
                3 => 7,
                4 => 8,
            ],
        ],
        24 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Add MP Recovery Rate',
            'values'  => [
                0 => 7,
                1 => 14,
                2 => 21,
                3 => 28,
                4 => 35,
            ],
        ],
        25 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Add Max BP',
            'values'  => [
                0 => 25,
                1 => 30,
                2 => 35,
                3 => 40,
                4 => 50,
            ],
        ],
        26 => [
            'type'    => 'Wind',
            'element' => 4,
            'name'    => 'Add BP Recovery Rate',
            'values'  => [
                0 => 3,
                1 => 5,
                2 => 7,
                3 => 10,
                4 => 15,
            ],
        ],
        29 => [
            'type'    => 'Lightning',
            'element' => 5,
            'name'    => 'Add Excellent Damage',
            'values'  => [
                0 => 15,
                1 => 20,
                2 => 25,
                3 => 30,
                4 => 40,
            ],
        ],
        30 => [
            'type'    => 'Lightning',
            'element' => 5,
            'name'    => 'Add Excellent Damage Rate',
            'values'  => [
                0 => 10,
                1 => 11,
                2 => 12,
                3 => 13,
                4 => 14,
            ],
        ],
        31 => [
            'type'    => 'Lightning',
            'element' => 5,
            'name'    => 'Add Critical Damage',
            'values'  => [
                0 => 30,
                1 => 32,
                2 => 35,
                3 => 40,
                4 => 50,
            ],
        ],
        32 => [
            'type'    => 'Lightning',
            'element' => 5,
            'name'    => 'Add Critical Damage Rate',
            'values'  => [
                0 => 8,
                1 => 9,
                2 => 10,
                3 => 11,
                4 => 12,
            ],
        ],
        36 => [
            'type'    => 'Earth',
            'element' => 6,
            'name'    => 'Add Vitality',
            'values'  => [
                0 => 30,
                1 => 32,
                2 => 34,
                3 => 36,
                4 => 38,
            ],
        ],
    ],
    'bonus' => [
        0 => [
            'min_sec'      => 0,
            'max_sec'      => 4,
            'name'         => 'Add Physi Damage',
            'value'        => 11,
            'req_elements' => [
                0 => 1,
                1 => 5,
                2 => 3,
                3 => 0,
                4 => 0,
            ],
        ],
        1 => [
            'min_sec'      => 0,
            'max_sec'      => 4,
            'name'         => 'Add Magic Damage',
            'value'        => 11,
            'req_elements' => [
                0 => 5,
                1 => 3,
                2 => 1,
                3 => 0,
                4 => 0,
            ],
        ],
        2 => [
            'min_sec'      => 5,
            'max_sec'      => 5,
            'name'         => 'Add Damage',
            'value'        => 5,
            'req_elements' => [
                0 => 1,
                1 => 5,
                2 => 3,
                3 => 0,
                4 => 0,
            ],
        ],
        3 => [
            'min_sec'      => 5,
            'max_sec'      => 5,
            'name'         => 'Add Skill Damage',
            'value'        => 11,
            'req_elements' => [
                0 => 5,
                1 => 3,
                2 => 1,
                3 => 0,
                4 => 0,
            ],
        ],
        4 => [
            'min_sec'      => 6,
            'max_sec'      => 12,
            'name'         => 'Add Defense',
            'value'        => 24,
            'req_elements' => [
                0 => 2,
                1 => 6,
                2 => 4,
                3 => 0,
                4 => 0,
            ],
        ],
        5 => [
            'min_sec'      => 6,
            'max_sec'      => 12,
            'name'         => 'Add Max HP',
            'value'        => 29,
            'req_elements' => [
                0 => 6,
                1 => 4,
                2 => 2,
                3 => 0,
                4 => 0,
            ],
        ],
    ],
];
