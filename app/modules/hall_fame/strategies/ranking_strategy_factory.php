<?php

namespace MUCRM\modules\hall_fame\strategies;

class ranking_strategy_factory
{
    public static function make(string $table): ranking_strategy_interface
    {
        $table = strtolower(trim($table));

        $characterTables = ['character', 'characteres', 'personagem', 'personagens'];
        $guildTables = ['guild', 'guilds', 'guilda', 'guildas'];

        if (in_array($table, $characterTables, true)) {
            return new character_ranking_strategy();
        }

        if (in_array($table, $guildTables, true)) {
            return new guild_ranking_strategy();
        }

        return new custom_table_ranking_strategy();
    }
}
