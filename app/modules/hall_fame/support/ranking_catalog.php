<?php

namespace MUCRM\modules\hall_fame\support;

use MUCRM\modules\hall_fame\strategies\ranking_strategy_factory;

/** Builds ranking blocks from config/rankings.php for pages and home. */
class ranking_catalog
{
    public static function enabled(string $scope): bool
    {
        $value = config('rankings.' . $scope . '.enable');

        return $value === true || $value === 1 || $value === '1';
    }

    public static function limit(string $scope): int
    {
        return max(1, min(100, (int) config('rankings.' . $scope . '.limit', 10)));
    }

    public static function style(string $scope): string
    {
        $style = (string) config('rankings.' . $scope . '.style', 'table');

        return in_array($style, ['compact', 'box', 'table'], true) ? $style : 'table';
    }

    /** @return list<array<string, mixed>> */
    public static function items(string $scope): array
    {
        if (!self::enabled($scope)) {
            return [];
        }

        $list = config('rankings.' . $scope . '.rankings', []);

        if (!is_array($list)) {
            return [];
        }

        $items = [];

        foreach ($list as $item) {
            if (!is_array($item) || trim((string) ($item['title'] ?? '')) === '') {
                continue;
            }

            $item['title'] = trim((string) $item['title']);
            $item['slug'] = self::slug($item);
            $items[] = $item;
        }

        return $items;
    }

    public static function by_slug(string $slug): ?array
    {
        $slug = strtolower(trim($slug));

        foreach (self::items('geral_stats') as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function slug(array $item): string
    {
        $slug = strtolower(trim((string) ($item['slug'] ?? '')));

        if ($slug !== '' && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            return $slug;
        }

        $text = strtolower(trim((string) ($item['title'] ?? 'ranking')));
        $text = strtr($text, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
            'é' => 'e', 'ê' => 'e', 'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ç' => 'c',
        ]);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim($text, '-');

        return $text !== '' ? $text : 'ranking';
    }

    public static function is_guild(array $item): bool
    {
        $table = strtolower(trim((string) ($item['table'] ?? '')));

        return in_array($table, ['guild', 'guilds', 'guilda', 'guildas'], true);
    }

    public static function column(array $item): string
    {
        $column = trim((string) ($item['column'] ?? ''));

        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $column)) {
            return $column;
        }

        return self::is_guild($item) ? 'fame' : 'level';
    }

    public static function url(array $item): string
    {
        $target = self::find_geral($item);

        if ($target) {
            return (string) to('rankings.show', ['slug' => $target['slug']]);
        }

        return (string) to('rankings');
    }

    /** @return list<array<string, mixed>> */
    public static function panels(string $scope, ?int $limit = null): array
    {
        $limit = $limit ?? self::limit($scope);
        $blocks = [];

        foreach (self::items($scope) as $item) {
            $blocks[] = self::block($item, $limit);
        }

        return $blocks;
    }

    /** @return array<string, mixed> */
    public static function block(array $item, int $limit): array
    {
        $strategy = ranking_strategy_factory::make((string) ($item['table'] ?? 'characteres'));
        $rows = $strategy->fetch($item, $limit);
        $raw = [];

        foreach ($rows as $row) {
            if (isset($row['raw'])) {
                $raw[] = $row['raw'];
            }
        }

        return [
            'titulo' => (string) $item['title'],
            'tag' => (string) ($item['tag'] ?? ''),
            'coluna' => self::column($item),
            'slug' => (string) $item['slug'],
            'url' => self::url($item),
            'guild' => self::is_guild($item),
            'linhas' => $raw,
            'items' => $rows,
        ];
    }

    private static function find_geral(array $item): ?array
    {
        $slug = self::slug($item);
        $column = self::column($item);
        $guild = self::is_guild($item);

        foreach (self::items('geral_stats') as $geral) {
            if ($geral['slug'] === $slug) {
                return $geral;
            }
        }

        foreach (self::items('geral_stats') as $geral) {
            if (self::column($geral) === $column && self::is_guild($geral) === $guild) {
                return $geral;
            }
        }

        return null;
    }
}
