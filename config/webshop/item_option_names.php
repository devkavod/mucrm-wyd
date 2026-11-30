<?php

/**
 *   Somente se o GameServer do cliente tiver ItemOptionName.txt
 *   (geralmente Season 6+ / IGCN).
 *   Em Fireteam S1/S2/S2.5/S4 este arquivo PODE ser ignorado:
 *   o tooltip usa excellent_options.php (campo label).
 *
 * COMO CONFIGURAR
 *   1) Em webshop.php defina: 'excellent_text_mode' => 'named'
 *   2) Copie os nomes do ItemOptionName.txt do Data do servidor:
 *        Index  OptionIndex  "Name"
 *   3) Mapeamento:
 *        common  = Index 0 → OptionIndex 80..127 (excellent/wings/etc.)
 *        ancient = Index 1 → OptionIndex 0..35   (nomes de opção de set)
 *
 * ARQUIVOS RELACIONADOS
 *   webshop.php             — excellent_text_mode
 *   excellent_options.php   — labels clássicos (fallback e modo classic)
 *   ancient_sets.php        — usa ancient.* para nomear opções do set
 *
 * REFERÊNCIA NO GAMESERVER
 *   ItemOptionName.txt
 * ============================================================================
 */

return [
    'common' => [
        80  => 'Add Physi Damage',
        81  => 'Add Magic Damage',
        82  => 'Add Defense Success Rate',
        83  => 'Add Defense',
        84  => 'Add Critical Damage Rate',
        85  => 'Add HP Recovery Rate',
        86  => 'Add Money Amount Drop Rate',
        87  => 'Mul Defense Success Rate',
        88  => 'Add Damage Reflect',
        89  => 'Add Damage Reduction',
        90  => 'Mul MP',
        91  => 'Mul HP',
        92  => 'Add Excellent Damage Rate',
        93  => 'Add Physic Damage By Level',
        94  => 'Mul Physic',
        95  => 'Add Magic Damage By Level',
        96  => 'Mul Magic Damage',
        97  => 'Add Speed',
        98  => 'Add HP Hunt',
        99  => 'Add MP Hunt',
        100 => 'Add Wing HP',
        101 => 'Add Wing MP',
        102 => 'Add Ignore Defense Rate',
        103 => 'Add BP',
        104 => 'Mul BP',
        105 => 'Add Wing Leadership',
        106 => 'Protection',
        107 => 'Destruction',
        108 => 'Illusion',
        109 => 'Add Full Damage Reflect Rate',
        110 => 'Add Defensive Full HP Restore Rate',
        111 => 'Add Defensive Full MP Restore Rate',
        112 => 'Add Dinorant',
        113 => 'Add Curse Damage',
        114 => 'Add Curse Damage By Level',
        115 => 'Mul Curse Damage',
        116 => 'Add Double Damage Rate',
        117 => 'Add Experience Rate',
        118 => 'Add Combo Experience Rate',
        119 => 'Add HP',
        120 => 'Add MP',
        121 => 'Add HP By Level',
        122 => 'Add MP By Level',
        123 => 'Add Damage',
        124 => 'Add Damage By Level',
        125 => 'Mul Damage',
        126 => 'Add Defense By Level',
        127 => 'Mul Defense',
    ],

    'ancient' => [
        0  => 'Add Strength',
        1  => 'Add Dexterity',
        2  => 'Add Energy',
        3  => 'Add Vitality',
        4  => 'Add Leadership',
        5  => 'Add Minimum Physic Damage',
        6  => 'Add Maximum Physic Damage',
        7  => 'Mul Magic Damage',
        8  => 'Add Physic Damage',
        9  => 'Mul Attack Success Rate',
        10 => 'Add Defense',
        11 => 'Add Max Life',
        12 => 'Add Max Mana',
        13 => 'Add Max BP',
        14 => 'Add BP Recovery',
        15 => 'Add Critical Damage Rate',
        16 => 'Add Critical Damage',
        17 => 'Add Excellent Damage Rate',
        18 => 'Add Excellent Damage',
        19 => 'Add Skill Damage',
        20 => 'Add Double Damage Rate',
        21 => 'Add Ignore Defense Rate',
        22 => 'Mul Shield Defense',
        23 => 'Mul Two Hand Physic Damage',
        24 => 'Add Physic Damage By Strength',
        25 => 'Add Physic Damage By Dexterity',
        26 => 'Add Defense By Strength',
        27 => 'Add Defense By Vitality',
        28 => 'Add Magic Damage By Energy',
        29 => 'Add Ice Damage',
        30 => 'Add Poison Damage',
        31 => 'Add Lightning Damage',
        32 => 'Add Fire Damage',
        33 => 'Add Earth Damage',
        34 => 'Add Wind Damage',
        35 => 'Add Water Damage',
    ],
];
