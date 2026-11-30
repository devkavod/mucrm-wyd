<?php

/**
 *   Para renomear um set (ex.: "Warrior") ou alterar as opções/valores
 *   que aparecem no bloco Ancient do tooltip.
 *
 * COMO CONFIGURAR
 *   Chave = ID do set (mesmo número usado em ancient_items.php como TierI/TierII)
 *   Campos:
 *     name    → nome do set no tooltip ("Set Ancient: …")
 *     options → lista de { opt, val }
 *               opt = ID em item_option_names.ancient
 *               val = valor numérico (+10, +20…)
 *
 * ARQUIVOS RELACIONADOS
 *   ancient_items.php       — quais itens usam qual set
 *   item_option_names.php   — nomes das opções (bloco ancient)
 *
 * REFERÊNCIA NO GAMESERVER
 *   ItemSetOption.txt / IGC_ItemSetOption.xml
 * ============================================================================
 */

return  [
    1 => [
        'name'    => 'Warrior',
        'options' => [
            0 => [
                'opt' => 0,
                'val' => 10,
            ],
            1 => [
                'opt' => 19,
                'val' => 10,
            ],
            2 => [
                'opt' => 13,
                'val' => 20,
            ],
            3 => [
                'opt' => 14,
                'val' => 5,
            ],
            4 => [
                'opt' => 10,
                'val' => 20,
            ],
            5 => [
                'opt' => 1,
                'val' => 10,
            ],
        ],
    ],
    2 => [
        'name'    => 'Anonymous',
        'options' => [
            0 => [
                'opt' => 11,
                'val' => 50,
            ],
            1 => [
                'opt' => 1,
                'val' => 50,
            ],
            2 => [
                'opt' => 22,
                'val' => 25,
            ],
        ],
    ],
    3 => [
        'name'    => 'Hyperion',
        'options' => [
            0 => [
                'opt' => 2,
                'val' => 15,
            ],
            1 => [
                'opt' => 1,
                'val' => 15,
            ],
        ],
    ],
    4 => [
        'name'    => 'Mist',
        'options' => [
            0 => [
                'opt' => 3,
                'val' => 20,
            ],
            1 => [
                'opt' => 19,
                'val' => 30,
            ],
        ],
    ],
    5 => [
        'name'    => 'Eplete',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 15,
            ],
            1 => [
                'opt' => 9,
                'val' => 50,
            ],
            2 => [
                'opt' => 7,
                'val' => 5,
            ],
            3 => [
                'opt' => 11,
                'val' => 50,
            ],
        ],
    ],
    6 => [
        'name'    => 'Berserker',
        'options' => [
            0 => [
                'opt' => 6,
                'val' => 10,
            ],
            1 => [
                'opt' => 6,
                'val' => 20,
            ],
            2 => [
                'opt' => 6,
                'val' => 30,
            ],
            3 => [
                'opt' => 6,
                'val' => 40,
            ],
        ],
    ],
    7 => [
        'name'    => 'Garuda',
        'options' => [
            0 => [
                'opt' => 13,
                'val' => 30,
            ],
            1 => [
                'opt' => 20,
                'val' => 5,
            ],
            2 => [
                'opt' => 2,
                'val' => 15,
            ],
            3 => [
                'opt' => 11,
                'val' => 50,
            ],
        ],
    ],
    8 => [
        'name'    => 'Cloud',
        'options' => [
            0 => [
                'opt' => 15,
                'val' => 20,
            ],
        ],
    ],
    9 => [
        'name'    => 'Kantata',
        'options' => [
            0 => [
                'opt' => 2,
                'val' => 15,
            ],
            1 => [
                'opt' => 3,
                'val' => 30,
            ],
            2 => [
                'opt' => 7,
                'val' => 10,
            ],
            3 => [
                'opt' => 0,
                'val' => 15,
            ],
        ],
    ],
    10 => [
        'name'    => 'Rave',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 20,
            ],
            1 => [
                'opt' => 20,
                'val' => 10,
            ],
        ],
    ],
    11 => [
        'name'    => 'Hyon',
        'options' => [
            0 => [
                'opt' => 10,
                'val' => 25,
            ],
            1 => [
                'opt' => 20,
                'val' => 10,
            ],
            2 => [
                'opt' => 19,
                'val' => 20,
            ],
        ],
    ],
    12 => [
        'name'    => 'Vicious',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 15,
            ],
            1 => [
                'opt' => 8,
                'val' => 15,
            ],
            2 => [
                'opt' => 20,
                'val' => 10,
            ],
        ],
    ],
    13 => [
        'name'    => 'Apollo',
        'options' => [
            0 => [
                'opt' => 2,
                'val' => 10,
            ],
            1 => [
                'opt' => 7,
                'val' => 5,
            ],
            2 => [
                'opt' => 19,
                'val' => 10,
            ],
            3 => [
                'opt' => 12,
                'val' => 30,
            ],
            4 => [
                'opt' => 11,
                'val' => 30,
            ],
            5 => [
                'opt' => 13,
                'val' => 20,
            ],
        ],
    ],
    14 => [
        'name'    => 'Barnake',
        'options' => [
            0 => [
                'opt' => 7,
                'val' => 10,
            ],
            1 => [
                'opt' => 2,
                'val' => 20,
            ],
        ],
    ],
    15 => [
        'name'    => 'Evis',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 15,
            ],
            1 => [
                'opt' => 3,
                'val' => 20,
            ],
            2 => [
                'opt' => 7,
                'val' => 10,
            ],
        ],
    ],
    16 => [
        'name'    => 'Sylion',
        'options' => [
            0 => [
                'opt' => 20,
                'val' => 5,
            ],
            1 => [
                'opt' => 15,
                'val' => 5,
            ],
            2 => [
                'opt' => 10,
                'val' => 20,
            ],
        ],
    ],
    17 => [
        'name'    => 'Heras',
        'options' => [
            0 => [
                'opt' => 0,
                'val' => 15,
            ],
            1 => [
                'opt' => 7,
                'val' => 10,
            ],
            2 => [
                'opt' => 22,
                'val' => 5,
            ],
            3 => [
                'opt' => 2,
                'val' => 15,
            ],
            4 => [
                'opt' => 9,
                'val' => 50,
            ],
        ],
    ],
    18 => [
        'name'    => 'Minet',
        'options' => [
            0 => [
                'opt' => 2,
                'val' => 30,
            ],
            1 => [
                'opt' => 10,
                'val' => 30,
            ],
        ],
    ],
    19 => [
        'name'    => 'Anubis',
        'options' => [
            0 => [
                'opt' => 20,
                'val' => 10,
            ],
            1 => [
                'opt' => 12,
                'val' => 50,
            ],
            2 => [
                'opt' => 7,
                'val' => 10,
            ],
        ],
    ],
    20 => [
        'name'    => 'Isis',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 10,
            ],
            1 => [
                'opt' => 20,
                'val' => 10,
            ],
            2 => [
                'opt' => 2,
                'val' => 30,
            ],
        ],
    ],
    21 => [
        'name'    => 'Ceto',
        'options' => [
            0 => [
                'opt' => 1,
                'val' => 10,
            ],
            1 => [
                'opt' => 11,
                'val' => 50,
            ],
            2 => [
                'opt' => 10,
                'val' => 20,
            ],
            3 => [
                'opt' => 22,
                'val' => 5,
            ],
            4 => [
                'opt' => 2,
                'val' => 10,
            ],
        ],
    ],
    22 => [
        'name'    => 'Drake',
        'options' => [
            0 => [
                'opt' => 1,
                'val' => 20,
            ],
            1 => [
                'opt' => 8,
                'val' => 25,
            ],
            2 => [
                'opt' => 20,
                'val' => 20,
            ],
        ],
    ],
    23 => [
        'name'    => 'Gaia',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 10,
            ],
            1 => [
                'opt' => 12,
                'val' => 25,
            ],
            2 => [
                'opt' => 0,
                'val' => 10,
            ],
            3 => [
                'opt' => 20,
                'val' => 5,
            ],
        ],
    ],
    24 => [
        'name'    => 'Fase',
        'options' => [
            0 => [
                'opt' => 11,
                'val' => 100,
            ],
            1 => [
                'opt' => 12,
                'val' => 100,
            ],
        ],
    ],
    25 => [
        'name'    => 'Odin',
        'options' => [
            0 => [
                'opt' => 2,
                'val' => 15,
            ],
            1 => [
                'opt' => 11,
                'val' => 50,
            ],
            2 => [
                'opt' => 9,
                'val' => 50,
            ],
            3 => [
                'opt' => 1,
                'val' => 30,
            ],
        ],
    ],
    26 => [
        'name'    => 'Elvian',
        'options' => [
            0 => [
                'opt' => 1,
                'val' => 30,
            ],
        ],
    ],
    27 => [
        'name'    => 'Argo',
        'options' => [
            0 => [
                'opt' => 6,
                'val' => 20,
            ],
            1 => [
                'opt' => 19,
                'val' => 25,
            ],
        ],
    ],
    28 => [
        'name'    => 'Karis',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 15,
            ],
            1 => [
                'opt' => 20,
                'val' => 10,
            ],
        ],
    ],
    29 => [
        'name'    => 'Gywen',
        'options' => [
            0 => [
                'opt' => 1,
                'val' => 30,
            ],
            1 => [
                'opt' => 5,
                'val' => 20,
            ],
            2 => [
                'opt' => 10,
                'val' => 20,
            ],
            3 => [
                'opt' => 6,
                'val' => 20,
            ],
        ],
    ],
    30 => [
        'name'    => 'Aruan',
        'options' => [
            0 => [
                'opt' => 8,
                'val' => 10,
            ],
            1 => [
                'opt' => 20,
                'val' => 10,
            ],
            2 => [
                'opt' => 19,
                'val' => 20,
            ],
        ],
    ],
    31 => [
        'name'    => 'Gaion',
        'options' => [
            0 => [
                'opt' => 21,
                'val' => 5,
            ],
            1 => [
                'opt' => 20,
                'val' => 15,
            ],
            2 => [
                'opt' => 19,
                'val' => 15,
            ],
        ],
    ],
    32 => [
        'name'    => 'Muren',
        'options' => [
            0 => [
                'opt' => 19,
                'val' => 10,
            ],
            1 => [
                'opt' => 7,
                'val' => 10,
            ],
            2 => [
                'opt' => 20,
                'val' => 10,
            ],
        ],
    ],
    33 => [
        'name'    => 'Agnis',
        'options' => [
            0 => [
                'opt' => 20,
                'val' => 10,
            ],
            1 => [
                'opt' => 10,
                'val' => 40,
            ],
            2 => [
                'opt' => 19,
                'val' => 20,
            ],
        ],
    ],
    34 => [
        'name'    => 'Broy',
        'options' => [
            0 => [
                'opt' => 8,
                'val' => 20,
            ],
            1 => [
                'opt' => 19,
                'val' => 20,
            ],
            2 => [
                'opt' => 2,
                'val' => 30,
            ],
        ],
    ],
    35 => [
        'name'    => 'Chrono',
        'options' => [
            0 => [
                'opt' => 20,
                'val' => 20,
            ],
            1 => [
                'opt' => 10,
                'val' => 60,
            ],
            2 => [
                'opt' => 19,
                'val' => 30,
            ],
        ],
    ],
    36 => [
        'name'    => 'Sedemen',
        'options' => [
            0 => [
                'opt' => 7,
                'val' => 15,
            ],
            1 => [
                'opt' => 19,
                'val' => 25,
            ],
            2 => [
                'opt' => 2,
                'val' => 30,
            ],
        ],
    ],
];
