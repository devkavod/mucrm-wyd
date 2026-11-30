<?php

namespace MUCRM\shared\services\vault\decoders;

use MUCRM\shared\services\vault\contracts\item_decoder_interface;

class item_decoder_factory
{
    public static function make(string $serverType): item_decoder_interface
    {
        return match (strtoupper($serverType)) {
            'OLD', '97D', '99I' => new old_item_decoder(),
            default => new new_item_decoder(),
        };
    }
}
