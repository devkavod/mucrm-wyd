<?php

namespace MUCRM\shared\services\vault\decoders;

use MUCRM\shared\services\vault\contracts\item_decoder_interface;
use MUCRM\shared\services\vault\support\item_identity;

/**
 * Layout de 10 bytes (20 caracteres) das versões antigas:
 *
 *  byte 0      seção (3 bits altos) + índice (5 bits baixos)
 *  byte 1      skill (0x80) + level (0x78) + luck (0x04) + option (0x03)
 *  byte 2      durabilidade (ou quantidade, em itens empilháveis)
 *  bytes 3-6   serial (o byte 3 vale 0xF9 quando o índice passa de 31)
 *  byte 7      seção +8 (0x80) + option +4 (0x40) + excelentes (0x3F)
 *  byte 8      ancient
 */
class old_item_decoder implements item_decoder_interface
{
    private const HEX_LENGTH = 20;

    private const SECTION_HIGH_BIT = 0x80;

    private const OPTION_PLUS_FOUR_BIT = 0x40;

    private const EXCELLENT_MASK = 0x3F;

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

        $optionByte = hexdec(substr($slotHex, 2, 2));
        $durability = hexdec(substr($slotHex, 4, 2));
        $exeByte    = hexdec(substr($slotHex, 14, 2));

        $idData        = $this->parse_item_id(substr($slotHex, 0, 2));
        $idItem        = $idData['index'] + (substr($slotHex, 6, 2) === 'F9' ? 32 : 0);
        $section       = $idData['section'] + (($exeByte & self::SECTION_HIGH_BIT) ? 8 : 0);
        $excellentBits = $exeByte & self::EXCELLENT_MASK;

        $is_fenrir     = item_identity::is_fenrir($section, $idItem);
        $exeOptionBits = $is_fenrir ? 0 : $excellentBits;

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
            'is_ancient'   => false,
            'ancient_tier' => 0,
            'is_380'       => false,
            'harmony'      => ['has_harmony' => false, 'type' => 0, 'level' => 0],
            'sockets'      => [],
        ];
    }

    /**
     * Extrai Seção (3 bits) e Index (5 bits) de 1 Byte em Hexadecimal
     */
    private function parse_item_id(string $hex): array
    {
        $val = hexdec($hex);

        return [
            'section' => ($val >> 5) & 0x07,
            'index'   => $val & 0x1F,
        ];
    }
}
