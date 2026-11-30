<?php

namespace MUCRM\modules\account\support;

/** WYD display labels */
class labels
{
    public static function class_name(mixed $id): string
    {
        return match ((int) $id) {
            0 => 'TK',
            1 => 'FM',
            2 => 'BM',
            3 => 'HT',
            default => '-',
        };
    }

    public static function evolution(mixed $id): string
    {
        return match ((int) $id) {
            1 => 'Mortal',
            2 => 'Arch',
            3 => 'Celestial',
            4 => 'Sub Celestial',
            5 => 'Hardcore',
            default => '-',
        };
    }

    public static function kingdom(mixed $id): string
    {
        return match ((int) $id) {
            7 => 'Azul',
            8 => 'Vermelho',
            default => 'Sem capa',
        };
    }

    public static function class_tone(mixed $id): string
    {
        return match ((int) $id) {
            0 => 'tk',
            1 => 'fm',
            2 => 'bm',
            3 => 'ht',
            default => 'na',
        };
    }

    public static function kingdom_tone(mixed $id): string
    {
        return match ((int) $id) {
            7 => 'azul',
            8 => 'vermelho',
            default => 'neutro',
        };
    }

    public static function text(mixed $name): string
    {
        $name = str_replace('_', ' ', trim((string) $name));

        return $name === '' ? '-' : $name;
    }
}
