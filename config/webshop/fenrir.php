<?php

/**
 * ============================================================================
 * FENRIR — Horn of Fenrir (13:37)
 * ============================================================================
 *
 * Arquivo: bootstrap/config/webshop/fenrir.php
 *
 * COMO O HEX DEFINE A VARIANTE (igual ItemMaker / ItemOption)
 *   Os bits Excellent do item 13:37 NÃO são “excelentes” de arma.
 *   Eles escolhem o tipo do Fenrir:
 *
 *     excellent_1 / bit 0x01 → +Damage     → Black  (+Destruir)
 *     excellent_2 / bit 0x02 → +Defense    → Blue   (+Proteger)
 *     excellent_3 / bit 0x04 → +Illusion   → Golden (+Ilusão)
 *     nenhum bit              → Red
 *     Damage+Defense (0x03) ou Illusion   → Golden
 *
 * QUANDO ABRIR ESTE ARQUIVO
 *   Para copiar/ajustar o texto EXATO do tooltip do client.
 *
 * COMO CONFIGURAR
 *   skill_label → skill no tooltip
 *   labels      → nome por tipo (red/blue/black/golden)
 *   stats       → linhas de atributo por tipo (ordem = ordem no tooltip)
 *
 * ARQUIVOS RELACIONADOS
 *   excellent_options.php → bloco `fenrir` (labels do shop/admin)
 *
 * REFERÊNCIA
 *   Item.txt seção 13 índice 37 | ItemMaker: Guards/Pets → Fenrir
 * ============================================================================
 */

return [
    'skill_label' => 'Habilidade Tempestade de plasma (Mana:50)',

    'labels' => [
        'red'    => 'Horn of Fenrir',
        'blue'   => 'Horn of Fenrir +Proteger',
        'black'  => 'Horn of Fenrir +Destruir',
        'golden' => 'Horn of Fenrir +Ilusão',
    ],

    'stats' => [
        // Red — sem bit excellent
        'red' => [
            'Pode ser invocado quando Fenrir estiver equipado. Habilidades melhorarão por meio de atualização.',
        ],

        // Blue — +Defense (0x02)
        'blue' => [
            'Absorve dano final 10%',
            'Aumenta a velocidade',
            'Pode ser invocado quando Fenrir estiver equipado.',
        ],

        // Black — +Damage (0x01)
        'black' => [
            'Aumenta dano final 10%',
            'Aumenta a velocidade',
            'Pode ser invocado quando Fenrir estiver equipado.',
        ],

        // Gold — +Illusion (0x04) ou Damage+Defense
        'golden' => [
            'Adicionado 200 de vida',
            'Adicionado 200 de Mana',
            'Adicionado ataque 33',
            'Adicionado magia 16',
            'Fenrir dourado',
            'Edição exclusiva dada somente para Heróis do MU',
            'Pode ser invocado quando Fenrir estiver equipado.',
        ],
    ],
];
