<?php

/**
 * ============================================================================
 * ÍNDICE — Configuração do WebShop / Tooltip de Itens
 * ============================================================================
 *
 * Pasta: bootstrap/config/webshop/
 * Abra ESTE arquivo primeiro para escolher o modo do servidor.
 * Depois edite apenas o(s) arquivo(s) da lista abaixo conforme a necessidade.
 *
 * ┌─────────────────────────────┬──────────────────────────────────────────────┐
 * │ Arquivo                     │ Quando abrir / o que configura               │
 * ├─────────────────────────────┼──────────────────────────────────────────────┤
 * │ excellent_options.php       │ Textos das opções EXCELLENT (arma/armor/asa)│
 * │ item_option_names.php       │ Nomes OptionIndex (só S6+ com ItemOptionName)│
 * │ fenrir.php                  │ Nome/stats/skill do Horn of Fenrir           │
 * │ skills.php                  │ Cadastro de skills (nome, mana, dano)        │
 * │ item_skills.php             │ Qual skill cada item usa (seção:índice)      │
 * │ ancient_items.php           │ Quais itens são ancient (seção:índice)       │
 * │ ancient_sets.php            │ Sets ancient (nome + opções do set)          │
 * │ socket_items.php            │ Quais itens aceitam socket (só se enabled)   │
 * │ socket_options.php          │ Seeds/bonuses de socket (nomes e valores)    │
 * │ refine380_items.php         │ Quais itens têm opção 380                    │
 * │ refine380_options.php       │ Textos das opções 380                        │
 * │ harmony_options.php         │ Opções Jewel of Harmony (nome + valores)     │
 * └─────────────────────────────┴──────────────────────────────────────────────┘
 *
 * Ligue/desligue Socket em sockets_enabled neste arquivo (false = Season baixa).
 *
 * Arquivos do GameServer (Data) usados como referência ao montar estas configs:
 *   Item.txt / ItemSetType.txt / ItemSetOption.txt / Skill.txt
 *   SocketItemType.txt / SocketItemOption.txt
 *   380ItemType.txt / 380ItemOption.txt / JewelOfharmony_option.txt
 *   ItemOption.txt / ItemOptionName.txt  (somente seasons novas)
 *
 * ============================================================================
 */

return [
    /**
     * Versão do hex no warehouse/inventário:
     *   1 = hex antigo (20 caracteres) — seasons bem antigas
     *   2 = hex novo (32 caracteres) — maioria dos servidores atuais
     */
    'db_version' => 2,

    /**
     * Como o tooltip monta o texto das opções excellent:
     *
     *   classic → usa o campo `label` de excellent_options.php
     *             Use em Season 1 / 2 / 2.5 / 4 (Fireteam e clássicos).
     *             Nesses servidores NÃO existe ItemOptionName.txt.
     *
     *   named   → tenta item_option_names.php via `index`;
     *             se faltar o nome, cai no `label` de excellent_options.php.
     *             Use em Season 6+ / IGCN que tenham ItemOptionName.txt.
     */
    'excellent_text_mode' => 'named',

    /**
     * Sistema de Socket (Seed Sphere):
     *
     *   false → Season 1 / 2 / 2.5 / 4 clássico (Fireteam etc.).
     *           O cliente IGNORA os últimos bytes do hex; o site também não
     *           pode interpretá-los como socket (bytes 00 viram seed Fire falsa).
     *
     *   true  → Season com SocketItemType (geralmente S4 socket / S6+).
     *           Só itens listados em socket_items.php mostram/aceitam socket.
     */
    'sockets_enabled' => true,

    /**
     * Nomes das categorias exibidas no mercado/admin (chave = section do Item.txt).
     * Edite apenas os textos; NÃO mude as chaves numéricas (0..15).
     */
    'categories_items' => [
        0  => 'Espadas',
        1  => 'Machados',
        2  => 'Maces',
        3  => 'Lanças',
        4  => 'Arcos/Bestas',
        5  => 'Cajados',
        6  => 'Escudos',
        7  => 'Capacetes',
        8  => 'Armaduras',
        9  => 'Calças',
        10 => 'Luvas',
        11 => 'Botas',
        12 => 'Asas',
        13 => 'Outros',
        14 => 'Joias e Consumíveis',
        15 => 'Poderes',
    ],
];
