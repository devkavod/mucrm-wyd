<?php

namespace MUCRM\modules\hall_fame\strategies;

use MUCRM\modules\account\models\character;

class custom_table_ranking_strategy implements ranking_strategy_interface
{
    public function fetch(array $ranking, int $limit): array
    {
        $table  = $ranking['table'];
        $column = $ranking['column'];

        $rows = character::query()
            ->select("Character.Name as name, Character.cLevel as level, Character.Avatar, Guild.G_Name as guild, Guild.G_Mark as gmark, r.{$column} as score")
            ->join("{$table} as r", "r.Name", "=", "Character.Name")
            ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
            ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
            ->where("Character.CtlCode", 0)
            ->order_by("r.{$column}", "DESC")
            ->limit($limit)
            ->get();

        return $rows->map(fn ($row) => [
            "name"   => $row->name,
            "level"  => $row->level,
            "avatar" => avatar($row->avatar),
            "guild"  => $row->guild ?? null,
            "gmark"  => $row->gmark,
            "score"  => $row->score,
            "type"   => 'char',
            "tag"    => ucfirst($ranking['tag']),
            "title"  => $ranking['title'],
        ])->get_items();
    }
}
