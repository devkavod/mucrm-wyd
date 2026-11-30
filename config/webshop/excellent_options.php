<?php

/**
 *   Sempre que quiser mudar o texto que aparece no tooltip para as opções
 *   excellent (arma, cajado, livro, armadura, asas 2ª/3ª/4ª geração).
 *   Ex.: traduzir para PT-BR, copiar o texto exato do client do servidor.
 *
 * COMO CONFIGURAR
 *   Cada categoria tem option_1 .. option_6 = bits do hex do item:
 *     option_1 = 0x01 | option_2 = 0x02 | option_3 = 0x04
 *     option_4 = 0x08 | option_5 = 0x10 | option_6 = 0x20
 *
 *   Bloco especial `fenrir` (item 13:37):
 *     option_1 = +Damage (Black) | option_2 = +Defense (Blue)
 *     option_3 = +Illusion (Gold) — mesma lógica do ItemMaker
 *
 *   Campos de cada opção:
 *     label → texto mostrado no tooltip (PRINCIPAL — edite este)
 *     index → OptionIndex (só usado se webshop.excellent_text_mode = named)
 *     value → valor de referência (informativo / seasons novas)
 *
 * MODO DO SERVIDOR (em webshop.php)
 *   classic → lê só o `label` daqui (S1/S2/S2.5/S4 sem ItemOptionName.txt)
 *   named   → tenta item_option_names.php; se faltar, usa o `label` daqui
 *
 * ARQUIVO RELACIONADO
 *   item_option_names.php — opcional, só seasons com ItemOptionName.txt
 *   webshop.php           — chave excellent_text_mode
 *
 * REFERÊNCIA NO GAMESERVER
 *   Clássico: textos fixos do client (não há TXT de nomes)
 *   Novo:     ItemOption.txt + ItemOptionName.txt
 * ============================================================================
 */

return [
    'weapons' => [
        'option_1' => ['index' => 99, 'value' => 8,  'label' => 'Increase Mana after killing monster +Mana/8'],
        'option_2' => ['index' => 98, 'value' => 8,  'label' => 'Increase Life after killing monster +Life/8'],
        'option_3' => ['index' => 97, 'value' => 7,  'label' => 'Increase Attacking(Wizardry)speed +7'],
        'option_4' => ['index' => 94, 'value' => 2,  'label' => 'Increase Damage +2%'],
        'option_5' => ['index' => 93, 'value' => 20, 'label' => 'Increase Damage +level/20'],
        'option_6' => ['index' => 92, 'value' => 10, 'label' => 'Excellent Damage Rate +10%'],
    ],

    'staffs' => [
        'option_1' => ['index' => 99, 'value' => 8,  'label' => 'Increase Mana after killing monster +Mana/8'],
        'option_2' => ['index' => 98, 'value' => 8,  'label' => 'Increase Life after killing monster +Life/8'],
        'option_3' => ['index' => 97, 'value' => 7,  'label' => 'Increase Attacking(Wizardry)speed +7'],
        'option_4' => ['index' => 96, 'value' => 2,  'label' => 'Increase Wizardry Damage +2%'],
        'option_5' => ['index' => 95, 'value' => 20, 'label' => 'Increase Wizardry Damage +level/20'],
        'option_6' => ['index' => 92, 'value' => 10, 'label' => 'Excellent Damage Rate +10%'],
    ],

    'books' => [
        'option_1' => ['index' => 99, 'value' => 8,  'label' => 'Increase Mana after killing monster +Mana/8'],
        'option_2' => ['index' => 98, 'value' => 8,  'label' => 'Increase Life after killing monster +Life/8'],
        'option_3' => ['index' => 97, 'value' => 7,  'label' => 'Increase Attacking(Wizardry)speed +7'],
        'option_4' => ['index' => 115, 'value' => 2, 'label' => 'Increase Curse Damage +2%'],
        'option_5' => ['index' => 114, 'value' => 20, 'label' => 'Increase Curse Damage +level/20'],
        'option_6' => ['index' => 92, 'value' => 10, 'label' => 'Excellent Damage Rate +10%'],
    ],

    'defense' => [
        'option_1' => ['index' => 86, 'value' => 40, 'label' => 'Increase Zen After Hunt +40%'],
        'option_2' => ['index' => 87, 'value' => 10, 'label' => 'Defense success rate +10%'],
        'option_3' => ['index' => 88, 'value' => 5,  'label' => 'Reflect Damage +5%'],
        'option_4' => ['index' => 89, 'value' => 4,  'label' => 'Damage Decrease +4%'],
        'option_5' => ['index' => 90, 'value' => 4,  'label' => 'Increase MaxMana +4%'],
        'option_6' => ['index' => 91, 'value' => 4,  'label' => 'Increase MaxHP +4%'],
    ],

    // 2ª gen + capas (bits 1/2/4/8/16) — Season 2+
    'wings_2nd' => [
        'option_1' => ['index' => 100, 'value' => 50,  'label' => 'Increase HP +50 additional'],
        'option_2' => ['index' => 101, 'value' => 50,  'label' => 'Increase Mana +50 additional'],
        'option_3' => ['index' => 102, 'value' => 3,   'label' => 'Ignore opponent\'s defensive power by 3%'],
        'option_4' => ['index' => 103, 'value' => 50,  'label' => 'Increase AG +50 additional'],
        'option_5' => ['index' => 97,  'value' => 5,   'label' => 'Increase Attack Speed +5'],
    ],

    // 3ª gen (bits 1/2/4/8) — Season 4+
    // Bits 5/6 NÃO entram aqui: marcam o Life da asa
    // (5 só = recuperação | 5+6 = dano adicional | só 6 = defesa adicional).
    'wings_3rd' => [
        'option_1' => ['index' => 102, 'value' => 5, 'label' => 'Ignore opponent\'s defensive power by 5%'],
        'option_2' => ['index' => 109, 'value' => 5, 'label' => '5% chance to reflect Damage completely'],
        'option_3' => ['index' => 110, 'value' => 5, 'label' => '5% chance to recover completely Life'],
        'option_4' => ['index' => 111, 'value' => 5, 'label' => '5% chance to recover completely Mana'],
    ],

    // 4ª gen / especiais (mesma regra dos bits 5/6 = Life)
    'wings_4th' => [
        'option_1' => ['index' => 102, 'value' => 5, 'label' => 'Ignore opponent\'s defensive power by 5%'],
        'option_2' => ['index' => 110, 'value' => 5, 'label' => '5% chance to recover completely Life'],
        'option_3' => ['index' => 116, 'value' => 4, 'label' => 'Increase Double Damage Rate +4%'],
        'option_4' => ['index' => 111, 'value' => 5, 'label' => '5% chance to recover completely Mana'],
    ],

    // Horn of Fenrir (13:37) — bits escolhem a variante (ItemMaker)
    'fenrir' => [
        'option_1' => ['index' => 0, 'value' => 0, 'label' => '+Damage (+Destruir / Black)'],
        'option_2' => ['index' => 0, 'value' => 0, 'label' => '+Defense (+Proteger / Blue)'],
        'option_3' => ['index' => 0, 'value' => 0, 'label' => '+Illusion (+Ilusão / Gold)'],
    ],
];
