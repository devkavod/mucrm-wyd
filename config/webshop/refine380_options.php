<?php

/**
 *   Para traduzir/renomear as opções 380 exibidas no tooltip
 *   (PvP damage, defense, HP, SD…).
 *
 * COMO CONFIGURAR
 *   Chave = ID da opção (referenciado em refine380_items.php)
 *   Campos:
 *     name  → texto no tooltip
 *     value → valor numérico (+10, +200…)
 *
 * ARQUIVOS RELACIONADOS
 *   refine380_items.php — quais itens usam quais IDs
 *
 * REFERÊNCIA NO GAMESERVER
 *   380ItemOption.txt / IGC_Item380Option.xml
 * ============================================================================
 */

return  [
    1 => [
        'name'  => 'Add Attack Success Rate PvP',
        'value' => 10,
    ],
    2 => [
        'name'  => 'Add Damage PvP',
        'value' => 200,
    ],
    3 => [
        'name'  => 'Add Defense Success Rate PvP',
        'value' => 10,
    ],
    4 => [
        'name'  => 'Add Defense PvP',
        'value' => 200,
    ],
    5 => [
        'name'  => 'Add Max HP',
        'value' => 200,
    ],
    6 => [
        'name'  => 'Add Max SD',
        'value' => 700,
    ],
    7 => [
        'name'  => 'Set SD Recovery Type',
        'value' => 1,
    ],
    8 => [
        'name'  => 'Add SD Recovery Rate',
        'value' => 2,
    ],
];
