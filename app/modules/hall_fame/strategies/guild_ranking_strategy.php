<?php

namespace MUCRM\modules\hall_fame\strategies;

use MUCRM\modules\account\models\guild;
use MUCRM\modules\account\support\{labels, safe_query};

class guild_ranking_strategy implements ranking_strategy_interface
{
    public function fetch(array $ranking, int $limit): array
    {
        $column = preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) ($ranking['column'] ?? ''))
            ? (string) $ranking['column']
            : 'fame';

        $limit = max(1, min(100, $limit));

        $rows = safe_query::rows(function () use ($column, $limit) {
            return guild::query()
                ->order_by($column, 'DESC')
                ->order_by('id', 'ASC')
                ->limit($limit)
                ->get();
        });

        $items = [];

        foreach ($rows as $index => $row) {
            $items[] = [
                'count' => $index + 1,
                'guild' => (string) ($row->name ?? ''),
                'name' => (string) ($row->name ?? ''),
                'master' => '',
                'avatar' => '',
                'gmark' => method_exists($row, 'mark_file') ? $row->mark_file() : null,
                'guild_number' => (int) ($row->guild ?? 0),
                'kingdom' => labels::kingdom($row->kingdom ?? 0),
                'kingdom_tone' => labels::kingdom_tone($row->kingdom ?? 0),
                'score' => (int) ($row->{$column} ?? 0),
                'type' => 'guild',
                'tag' => ucfirst((string) ($ranking['tag'] ?? '')),
                'title' => (string) ($ranking['title'] ?? ''),
                'raw' => $row,
            ];
        }

        return $items;
    }
}
