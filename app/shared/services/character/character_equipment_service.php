<?php

namespace MUCRM\shared\services\character;

use MUCRM\modules\account\models\character;
use MUCRM\shared\services\platform_cache;
use MUCRM\shared\services\vault\item_presenter;
use MUCRM\shared\services\vault\vault_service;

/**
 * Lê exclusivamente os slots de equipamento do Character.Inventory
 * (não o baú e não o inventário completo).
 *
 * Layout padrão MU Online (slots 0–11 no início do blob Inventory):
 * 0 right hand, 1 left hand, 2 helm, 3 armor, 4 pants, 5 gloves,
 * 6 boots, 7 wings, 8 pet/helper, 9 pendant, 10 ring1, 11 ring2.
 */
class character_equipment_service
{
    public const SLOT_RIGHT_HAND = 0;
    public const SLOT_LEFT_HAND  = 1;
    public const SLOT_HELMET     = 2;
    public const SLOT_ARMOR      = 3;
    public const SLOT_PANTS      = 4;
    public const SLOT_GLOVES     = 5;
    public const SLOT_BOOTS      = 6;
    public const SLOT_WINGS      = 7;
    public const SLOT_PET        = 8;
    public const SLOT_PENDANT    = 9;
    public const SLOT_RING_1     = 10;
    public const SLOT_RING_2     = 11;

    public const EQUIP_SLOT_COUNT = 12;

    /**
     * @return array{
     *   slots: array<int, array|null>,
     *   layout: list<array{key:string,label:string,slot:int}>,
     *   has_any: bool
     * }
     */
    public static function for_character(string $name): array
    {
        $name = trim($name);
        if ($name === '') {
            return self::empty_payload();
        }

        return platform_cache::remember(
            'profile',
            'char-equip:' . mb_strtolower($name),
            static fn () => self::build($name)
        );
    }

    /**
     * @return array{slots: array<int, array|null>, layout: list<array{key:string,label:string,slot:int}>, has_any: bool}
     */
    private static function build(string $name): array
    {
        $layout = self::layout();

        try {
            $row = character::select('Name', 'Inventory')
                ->where('Name', $name)
                ->first();
        } catch (\Throwable $e) {
            return [
                'slots'   => array_fill(0, self::EQUIP_SLOT_COUNT, null),
                'layout'  => $layout,
                'has_any' => false,
            ];
        }

        if (!$row || !isset($row->Inventory) || $row->Inventory === null || $row->Inventory === '') {
            return [
                'slots'   => array_fill(0, self::EQUIP_SLOT_COUNT, null),
                'layout'  => $layout,
                'has_any' => false,
            ];
        }

        $vault   = new vault_service('');
        $diviser = self::hex_size();
        $blob    = strtoupper(bin2hex($row->Inventory));

        $slots  = [];
        $hasAny = false;

        for ($slot = 0; $slot < self::EQUIP_SLOT_COUNT; $slot++) {
            $hex = substr($blob, $slot * $diviser, $diviser);

            if (!is_string($hex) || strlen($hex) < $diviser || self::is_empty_hex($hex, $diviser)) {
                $slots[$slot] = null;
                continue;
            }

            $hasAny = true;

            try {
                $proto     = $vault->find_shop_item_by_vault_hex($hex);
                $described = item_presenter::describe($hex, $proto, true);
                $details   = $described['details'] ?? [];

                $slots[$slot] = [
                    'slot'         => $slot,
                    'hex'          => $hex,
                    'known'        => (bool) $proto,
                    'name'         => $proto->name ?? 'Item desconhecido',
                    'display_name' => item_display_name($proto->name ?? 'Item desconhecido', $details),
                    'image'        => $proto->image ?? null,
                    'image_url'    => item_image($proto->image ?? null),
                    'level'        => (int) ($details['level'] ?? 0),
                    'is_excellent' => (bool) ($details['is_excellent'] ?? false),
                    'is_ancient'   => (bool) ($details['is_ancient'] ?? false),
                    'tooltip_html' => $proto
                        ? item_presenter::tooltip_html($details, $proto)
                        : '',
                ];
            } catch (\Throwable $e) {
                $slots[$slot] = [
                    'slot'         => $slot,
                    'hex'          => $hex,
                    'known'        => false,
                    'name'         => 'Item',
                    'display_name' => 'Item',
                    'image'        => null,
                    'image_url'    => item_image(null),
                    'level'        => 0,
                    'is_excellent' => false,
                    'is_ancient'   => false,
                    'tooltip_html' => '',
                ];
            }
        }

        return [
            'slots'   => $slots,
            'layout'  => $layout,
            'has_any' => $hasAny,
        ];
    }

    /**
     * @return list<array{key:string,label:string,slot:int}>
     */
    public static function layout(): array
    {
        return [
            ['key' => 'pendant', 'label' => 'Pingente',       'slot' => self::SLOT_PENDANT],
            ['key' => 'helmet',  'label' => 'Capacete',       'slot' => self::SLOT_HELMET],
            ['key' => 'weapon',  'label' => 'Arma principal', 'slot' => self::SLOT_RIGHT_HAND],
            ['key' => 'armor',   'label' => 'Armadura',       'slot' => self::SLOT_ARMOR],
            ['key' => 'shield',  'label' => 'Arma / Escudo',  'slot' => self::SLOT_LEFT_HAND],
            ['key' => 'wings',   'label' => 'Asas',           'slot' => self::SLOT_WINGS],
            ['key' => 'pants',   'label' => 'Calças',         'slot' => self::SLOT_PANTS],
            ['key' => 'pet',     'label' => 'Pet / Helper',   'slot' => self::SLOT_PET],
            ['key' => 'gloves',  'label' => 'Luvas',          'slot' => self::SLOT_GLOVES],
            ['key' => 'boots',   'label' => 'Botas',          'slot' => self::SLOT_BOOTS],
            ['key' => 'ring1',   'label' => 'Anel 1',         'slot' => self::SLOT_RING_1],
            ['key' => 'ring2',   'label' => 'Anel 2',         'slot' => self::SLOT_RING_2],
        ];
    }

    private static function empty_payload(): array
    {
        return [
            'slots'   => array_fill(0, self::EQUIP_SLOT_COUNT, null),
            'layout'  => self::layout(),
            'has_any' => false,
        ];
    }

    private static function hex_size(): int
    {
        return (int) config('webshop.db_version', 2) > 1 ? 32 : 20;
    }

    private static function is_empty_hex(string $hex, int $diviser): bool
    {
        $hex = strtoupper($hex);

        return $hex === ''
            || $hex === str_repeat('F', $diviser)
            || $hex === str_repeat('0', $diviser);
    }
}
