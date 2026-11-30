<?php

namespace MUCRM\shared\services\vault\data;

/**
 * Decide o que o shopping pode oferecer para um item e converte socket/harmony
 * para o byte do hex do MU Online a partir de bootstrap/config/webshop.
 */
class shop_item_options
{
    public const SOCKET_EMPTY = 255;

    private const ELEMENT_LABELS = [
        1 => 'Fogo (Ataque)',
        2 => 'Água (Defesa)',
        3 => 'Gelo (Utilidade)',
        4 => 'Vento (Recuperação)',
        5 => 'Raio (Excelente)',
        6 => 'Terra (Atributo)',
    ];

    public static function for(object $proto): array
    {
        $section = (int) ($proto->section ?? 0);
        $index   = (int) ($proto->id_item ?? 0);
        $code    = $section . ':' . $index;

        $socketsOn    = (bool) config('webshop.sockets_enabled', false);
        $max_sockets  = $socketsOn ? max(0, (int) config("webshop.socket_items.{$code}", 0)) : 0;
        $ancientTiers = config("webshop.ancient_items.{$code}");
        $options_380  = config("webshop.refine380_items.{$code}");
        $skillIndex   = config("webshop.item_skills.{$code}");
        $harmony_type = self::harmony_type($section, $index);
        $excellent    = self::excellent_labels($section, $index);

        return [
            'section'         => $section,
            'index'           => $index,
            'code'            => $code,
            'can_socket'      => $max_sockets > 0,
            'max_sockets'     => $max_sockets,
            'socket_seeds'    => $max_sockets > 0 ? self::socket_seed_groups() : [],
            'can_harmony'     => $harmony_type > 0,
            'harmony_type'    => $harmony_type,
            'harmony_options' => $harmony_type > 0 ? self::harmony_options($harmony_type) : [],
            'can_380'         => is_array($options_380) && $options_380 !== [],
            'options_380'     => is_array($options_380) ? array_values($options_380) : [],
            'can_ancient'     => is_array($ancientTiers) && ((int) ($ancientTiers[0] ?? 0) > 0 || (int) ($ancientTiers[1] ?? 0) > 0),
            'ancient_tiers'   => is_array($ancientTiers) ? [(int) ($ancientTiers[0] ?? 0), (int) ($ancientTiers[1] ?? 0)] : [0, 0],
            'can_skill'       => $skillIndex !== null && $skillIndex !== '' && (int) $skillIndex > 0,
            'skill_index'     => (int) ($skillIndex ?? 0),
            'can_excellent'   => $excellent !== [],
            'excellent'       => $excellent,
        ];
    }

    /**
     * Grupos de seeds para selects do shop/admin, já no byte do hex:
     * seedIndex + (nível - 1) * 50.
     */
    public static function socket_seed_groups(): array
    {
        $seeds  = (array) config('webshop.socket_options.seeds', []);
        $groups = [];

        foreach ($seeds as $seedIndex => $seed) {
            $element = (int) ($seed['element'] ?? 0);
            $group   = self::ELEMENT_LABELS[$element] ?? ((string) ($seed['type'] ?? 'Socket'));
            $name    = (string) ($seed['name'] ?? ('Seed ' . $seedIndex));
            $values  = array_values((array) ($seed['values'] ?? []));

            foreach ($values as $levelIdx => $value) {
                $byte = self::encode_socket((int) $seedIndex, $levelIdx + 1);

                $groups[$group][$byte] = "{$name} +{$value}";
            }
        }

        return $groups;
    }

    /**
     * Converte seed + nível (1–5) no byte gravado no hex do item.
     */
    public static function encode_socket(int $seedIndex, int $level): int
    {
        $level = max(1, min(5, $level));

        return $seedIndex + (($level - 1) * 50);
    }

    public static function is_valid_socket_byte(int $byte): bool
    {
        if ($byte === self::SOCKET_EMPTY) {
            return true;
        }

        if ($byte < 0 || $byte >= 250) {
            return false;
        }

        $seedIndex = $byte % 50;
        $level     = intdiv($byte, 50) + 1;
        $seed      = config("webshop.socket_options.seeds.{$seedIndex}");

        if (!is_array($seed)) {
            return false;
        }

        $values = array_values((array) ($seed['values'] ?? []));

        return $level >= 1 && $level <= count($values);
    }

    /**
     * Normaliza qualquer payload de sockets do shopping/combo em 5 bytes de hex.
     */
    public static function normalize_sockets(array $details): array
    {
        $raw = [];

        if (isset($details['sockets']) && is_array($details['sockets'])) {
            $raw = array_values($details['sockets']);
        } else {
            for ($i = 1; $i <= 5; $i++) {
                if (array_key_exists("socket_{$i}", $details)) {
                    $raw[] = $details["socket_{$i}"];
                } elseif (array_key_exists("socket{$i}", $details)) {
                    $raw[] = $details["socket{$i}"];
                }
            }
        }

        $bytes = array_fill(0, 5, self::SOCKET_EMPTY);

        foreach (array_slice($raw, 0, 5) as $i => $value) {
            $byte = (int) $value;

            // FE = socket vazio (slot existe); FF = sem socket.
            if ($byte === 254) {
                $bytes[$i] = 254;

                continue;
            }

            if ($byte === self::SOCKET_EMPTY || $byte >= 250) {
                $bytes[$i] = self::SOCKET_EMPTY;

                continue;
            }

            $bytes[$i] = self::is_valid_socket_byte($byte) ? $byte : self::SOCKET_EMPTY;
        }

        return $bytes;
    }

    public static function harmony_options(int $type): array
    {
        $source  = (array) config("webshop.harmony_options.{$type}", []);
        $options = [];

        foreach ($source as $optionIndex => $option) {
            $values = (array) ($option['values'] ?? []);
            $name   = (string) ($option['name'] ?? ('Option ' . $optionIndex));

            foreach ($values as $level => $value) {
                if ((int) $value <= 0) {
                    continue;
                }

                $options[] = [
                    'value' => self::encode_harmony((int) $optionIndex, (int) $level),
                    'label' => "{$name} +{$value}",
                ];
            }
        }

        return $options;
    }

    /**
     * Lista unificada para telas de combo (pacote pode misturar tipos de item).
     */
    public static function allharmony_options(): array
    {
        $options = [];

        foreach ([1, 2, 3] as $type) {
            foreach (self::harmony_options($type) as $option) {
                $options[$option['value']] = $option;
            }
        }

        return array_values($options);
    }

    public static function encode_harmony(int $optionIndex, int $level): int
    {
        return (($optionIndex & 0x0F) << 4) | ($level & 0x0F);
    }

    public static function is_valid_harmony_byte(int $byte, ?int $type = null): bool
    {
        if ($byte <= 0) {
            return true;
        }

        $types = $type ? [$type] : [1, 2, 3];

        foreach ($types as $harmony_type) {
            foreach (self::harmony_options($harmony_type) as $option) {
                if ((int) $option['value'] === $byte) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function normalize_harmony(int $byte, ?int $type = null): int
    {
        return self::is_valid_harmony_byte($byte, $type) ? $byte : 0;
    }

    private static function harmony_type(int $section, int $index): int
    {
        if ($section <= 4) {
            return 1;
        }

        if ($section === 5) {
            return 2;
        }

        if ($section >= 6 && $section <= 11) {
            return 3;
        }

        return 0;
    }

    private static function excellent_labels(int $section, int $index): array
    {
        return (new item_data_file_repository())->excellent_labels($section, $index);
    }
}
