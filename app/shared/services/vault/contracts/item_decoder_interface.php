<?php

namespace MUCRM\shared\services\vault\contracts;

interface item_decoder_interface
{
    /**
     * Decodifica a string Hexadecimal do item em um array estruturado
     *
     * @param string $slotHex
     * @return array|null
     */
    public function decode(string $slotHex): ?array;
}
