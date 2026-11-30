<?php

namespace MUCRM\shared\services\vault\calculators;

/**
 * Cálculo de dano/defesa por level no padrão MU Online
 * (incremento por nível do Item.txt + option adicional do hex).
 */
class item_stats_calculator
{
    public static function calc_power_step(int $section, int $index): float
    {
        return match ($section) {
            0, 1, 2 => 2.0,
            3 => 3.0,
            4 => match (true) {
                $index === 7 => 2.0, // Crossbows costumam subir mais lento
                $index < 8   => 3.0, // Bows
                default      => 2.0,
            },
            5       => 2.0, // Staffs / books usam o mesmo degrau de arma
            default => 0.0,
        };
    }

    public static function calculate_weapon_power(array $itemDetails): array
    {
        $level     = max(0, min(15, (int) ($itemDetails['level'] ?? 0)));
        $section   = (int) ($itemDetails['section'] ?? 0);
        $index     = (int) ($itemDetails['id_item'] ?? 0);
        $damageMin = (float) ($itemDetails['damage_min'] ?? 0);
        $damageMax = (float) ($itemDetails['damage_max'] ?? 0);

        if ($damageMin <= 0 && $damageMax <= 0) {
            return ['min' => 0, 'max' => 0];
        }

        $step = self::calc_power_step($section, $index);

        for ($i = 1; $i <= $level; $i++) {
            if ($i <= 9) {
                // +N por nível; a partir de +5 o cliente MU soma +1 extra.
                $bonus = $step + ($i >= 5 ? 1.0 : 0.0);
            } else {
                // +10..+15 usam tabela fixa do client (não o step da arma).
                $bonus = match ($i) {
                    10      => 4.0,
                    11      => 5.0,
                    12      => 6.0,
                    13      => 7.0,
                    14      => 8.0,
                    15      => 9.0,
                    default => 4.0,
                };
            }

            $damageMin += $bonus;
            $damageMax += $bonus;
        }

        // Option (+4/+8/+12/+16/+20/+24/+28) entra como Additional Damage flat.
        $additional = max(0, (int) ($itemDetails['additional'] ?? 0));

        if ($additional > 0) {
            $damageMin += $additional;
            $damageMax += $additional;
        }

        return [
            'min' => (int) floor($damageMin),
            'max' => (int) floor($damageMax),
        ];
    }

    public static function calculate_defense(array $itemDetails): int
    {
        $level   = max(0, min(15, (int) ($itemDetails['level'] ?? 0)));
        $section = (int) ($itemDetails['section'] ?? 0);
        $baseDef = (int) ($itemDetails['defense'] ?? 0);

        if ($section === 6) { // Escudos: +1 defesa por nível
            $finalDef = $baseDef + $level;
        } else { // Armaduras e Asas: +3 por nível + tabela extra após +9
            $defenseBonus = $level * 3;

            if ($section !== 12 && $level > 9) {
                $extra = [0, 1, 3, 6, 10, 15, 21];
                $defenseBonus += $extra[$level - 10] ?? 0;
            }
            $finalDef = $baseDef + $defenseBonus;
        }

        if ($section !== 12 && ($itemDetails['additional'] ?? 0) > 0) {
            $finalDef += (int) $itemDetails['additional'];
        }

        // option_5 em asas 2ª gen é Attack Speed, não defesa — não soma aqui.

        return $finalDef;
    }
}
