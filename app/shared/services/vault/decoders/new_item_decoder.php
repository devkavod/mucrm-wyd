<?php

namespace MUCRM\shared\services\vault\decoders;

use MUCRM\shared\services\vault\contracts\item_decoder_interface;
use MUCRM\shared\services\vault\support\item_identity;

/**
 * Layout de 16 bytes (32 caracteres) usado pelo warehouse/inventário:
 *
 *  byte 0      índice do item (8 bits baixos)
 *  byte 1      skill (0x80) + level (0x78) + luck (0x04) + option (0x03)
 *  byte 2      durabilidade (ou quantidade, em itens empilháveis)
 *  bytes 3-6   serial
 *  byte 7      índice +256 (0x80) + option +4 (0x40) + excelentes (0x3F)
 *  byte 8      ancient
 *  byte 9      seção (0xF0) + opção 380 (0x08) + período (0x06)
 *  byte 10     harmony
 *  bytes 11-15 sockets
 */
class new_item_decoder implements item_decoder_interface
{
    private const HEX_LENGTH = 32;

    private const INDEX_HIGH_BIT = 0x80;

    private const OPTION_PLUS_FOUR_BIT = 0x40;

    private const EXCELLENT_MASK = 0x3F;

    private const OPTION_380_BIT = 0x08;

    public function decode(string $slotHex): ?array
    {
        $slotHex = strtoupper(trim($slotHex));

        if (strlen($slotHex) < self::HEX_LENGTH || !ctype_xdigit($slotHex)) {
            return null;
        }

        $slotHex = substr($slotHex, 0, self::HEX_LENGTH);

        if (str_starts_with($slotHex, 'FFFF') || ltrim($slotHex, '0') === '') {
            return null;
        }

        $optionByte  = hexdec(substr($slotHex, 2, 2));
        $durability  = hexdec(substr($slotHex, 4, 2));
        $exeByte     = hexdec(substr($slotHex, 14, 2));
        $ancientByte = hexdec(substr($slotHex, 16, 2));
        $typeByte    = hexdec(substr($slotHex, 18, 2));
        $harmonyByte = hexdec(substr($slotHex, 20, 2));

        $section       = ($typeByte & 0xF0) >> 4;
        $idItem        = hexdec(substr($slotHex, 0, 2)) + (($exeByte & self::INDEX_HIGH_BIT) ? 256 : 0);
        $excellentBits = $exeByte & self::EXCELLENT_MASK;

        $is_fenrir = item_identity::is_fenrir($section, $idItem);

        // No Fenrir os bits de excelente carregam a variante, não opções excelentes.
        $exeOptionBits = $is_fenrir ? 0 : $excellentBits;

        $isAncient   = $ancientByte > 0;
        $ancientTier = 0;

        if ($isAncient) {
            $masked      = $ancientByte & 0x0F;
            $ancientTier = ($masked === 1 || $masked === 5) ? 1 : 2;
        }

        $level    = ($optionByte & 0x78) >> 3;
        $quantity = item_identity::stack_quantity($section, $idItem, $level, $durability);

        return [
            'id_item'      => $idItem,
            'section'      => $section,
            'level'        => $level,
            'skill'        => (bool) ($optionByte & 0x80),
            'luck'         => (bool) ($optionByte & 0x04),
            'additional'   => (($optionByte & 0x03) + ($exeByte & self::OPTION_PLUS_FOUR_BIT ? 4 : 0)) * 4,
            'durability'   => $durability,
            'is_stackable' => $quantity > 1,
            'quantity'     => $quantity,
            'is_excellent' => $exeOptionBits > 0,
            'exe_options'  => [
                'option_1' => (bool) ($exeOptionBits & 0x01),
                'option_2' => (bool) ($exeOptionBits & 0x02),
                'option_3' => (bool) ($exeOptionBits & 0x04),
                'option_4' => (bool) ($exeOptionBits & 0x08),
                'option_5' => (bool) ($exeOptionBits & 0x10),
                'option_6' => (bool) ($exeOptionBits & 0x20),
            ],
            'is_fenrir'    => $is_fenrir,
            'fenrir_type'  => $is_fenrir ? item_identity::fenrir_type($excellentBits) : null,
            'is_ancient'   => $isAncient,
            'ancient_tier' => $ancientTier,
            'is_380'       => (bool) ($typeByte & self::OPTION_380_BIT),
            'harmony'      => [
                'has_harmony' => $harmonyByte > 0,
                'type'        => ($harmonyByte >> 4) & 0x0F,
                'level'       => $harmonyByte & 0x0F,
            ],
            'sockets' => $this->parse_sockets(substr($slotHex, 22, 10)),
        ];
    }

    /**
     * FF = slot inexistente | FE = slot vazio | 00..F9 = seed.
     * Atenção: 0x00 é seed Fire #0 válida — itens SEM socket do jogo costumam
     * vir com 0000000000 no fim; o tooltip só exibe se sockets_enabled + cadastro.
     */
    private function parse_sockets(string $socketsHex): array
    {
        $sockets = [];

        for ($i = 0; $i < 5; $i++) {
            $sockHex = substr($socketsHex, $i * 2, 2);
            $value   = hexdec($sockHex);

            if ($value === 255) {
                $sockets[] = ['status' => 'no_socket', 'seed_id' => null, 'sphere_level' => null];
            } elseif ($value === 254) {
                $sockets[] = ['status' => 'empty_socket', 'seed_id' => null, 'sphere_level' => null];
            } else {
                $sockets[] = [
                    'status'       => 'equipped',
                    'seed_id'      => $value,
                    'sphere_level' => (int) ($value / 50) + 1,
                    'hex'          => $sockHex,
                ];
            }
        }

        return $sockets;
    }
}
