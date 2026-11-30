<?php

namespace MUCRM\modules\hall_fame\strategies;

use MUCRM\modules\account\models\character;
use MUCRM\modules\account\support\{labels, safe_query};

class character_ranking_strategy implements ranking_strategy_interface
{
    public function fetch(array $ranking, int $limit): array
    {
        $column = preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) ($ranking['column'] ?? ''))
            ? (string) $ranking['column']
            : 'level';

        $limit = max(1, min(100, $limit));

        $rows = safe_query::rows(function () use ($column, $limit) {
            return character::query()
                ->where('nick', '!=', '')
                ->order_by($column, 'DESC')
                ->order_by('level', 'DESC')
                ->order_by('id', 'ASC')
                ->limit($limit)
                ->get();
        });

        $items = [];

        foreach ($rows as $index => $row) {
            $items[] = [
                'count' => $index + 1,
                'name' => (string) ($row->nick ?? ''),
                'level' => (int) ($row->level ?? 0),
                'class' => (int) ($row->class ?? 0),
                'class_name' => labels::class_name($row->class ?? 0),
                'evolution' => labels::evolution($row->evolution ?? 0),
                'kingdom' => labels::kingdom($row->kingdom ?? 0),
                'kingdom_tone' => labels::kingdom_tone($row->kingdom ?? 0),
                'class_tone' => labels::class_tone($row->class ?? 0),
                'guild_id' => (int) ($row->guild_id ?? 0),
                'avatar' => '',
                'guild' => null,
                'gmark' => null,
                'score' => (int) ($row->{$column} ?? 0),
                'type' => 'char',
                'tag' => ucfirst((string) ($ranking['tag'] ?? '')),
                'title' => (string) ($ranking['title'] ?? ''),
                'raw' => $row,
            ];
        }

        return $items;
    }
}
