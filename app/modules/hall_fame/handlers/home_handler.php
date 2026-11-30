<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\hall_fame\handlers;

use MUCRM\engine\foundation\f_controller;
use MUCRM\engine\support\config\config;
use MUCRM\modules\hall_fame\strategies\ranking_strategy_factory;
use MUCRM\shared\services\platform_cache;

class home_handler extends f_controller
{
    /**
     * Ponto de entrada para os rankings da Home.
     *
     * @return array
     */
    public static function rankings(): array
    {
        return self::processRankingsConfig("rankings.home_stats");
    }

    /**
     * Campeões de eventos da Home, na ordem em que os cards aparecem.
     * Para ligar um card ao banco, preencha 'table' e 'column'; sem isso ele mostra "A definir".
     *
     * @return array
     */
    public static function events(): array
    {
        $events = [
            ['key' => 'rei_do_mu', 'title' => 'Rei do Mu', 'slots' => 1, 'art' => 0, 'table' => 'Character', 'column' => 'KingOfMu'],
            ['key' => 'trio_pvp', 'title' => 'Trio PvP', 'slots' => 3, 'art' => 3, 'table' => null, 'column' => null],
            ['key' => 'dupla_pvp', 'title' => 'Dupla PvP', 'slots' => 2, 'art' => 1, 'table' => null, 'column' => null],
            ['key' => 'rei_de_devias', 'title' => 'Rei de Devias', 'slots' => 1, 'art' => 2, 'table' => null, 'column' => null],
            ['key' => 'battle_guild', 'title' => 'Battle Guild', 'slots' => 1, 'art' => 4, 'table' => null, 'column' => null],
        ];

        return array_map(static fn (array $event): array => $event + ['winners' => self::eventWinners($event)], $events);
    }

    /**
     * Vencedores de um evento (somente quem tem pontuação).
     *
     * @param array $event
     * @return array
     */
    private static function eventWinners(array $event): array
    {
        if (empty($event['table']) || empty($event['column'])) {
            return [];
        }

        return platform_cache::remember('home_rankings', 'event_' . $event['key'], function () use ($event) {
            try {
                $rows = ranking_strategy_factory::make($event['table'])->fetch($event + ['tag' => 'vitórias'], $event['slots']);

                return array_values(array_filter((array) $rows, static fn ($row): bool => (int) ($row['score'] ?? 0) > 0));
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    /**
     * Ponto de entrada para os rankings de eventos da Home.
     *
     * @return array
     */
    public static function rankingsEvents(): array
    {
        return self::processRankingsConfig("rankings.home_stats_events");
    }

    /**
     * Processa a chave de configuração e delega a geração do ranking.
     *
     * @param string $configKey
     * @return array
     */
    private static function processRankingsConfig(string $configKey): array
    {
        $config = config::get($configKey);

        if (!$config || !($config['enable'] ?? false)) {
            return [];
        }

        $style = $config['style'] ?? 'box';
        $limit = (int) ($config['limit'] ?? 5);
        $cacheKey = md5($configKey . '|' . $style . '|' . $limit . '|' . json_encode($config['rankings'] ?? []));

        return platform_cache::remember('home_rankings', $cacheKey, function () use ($style, $config, $limit) {
            return match ($style) {
                'box' => self::generateRankingsBox($config['rankings']),
                'table', 'compact' => self::generateRankingsTable($config['rankings'], $limit),
                default => self::generateRankingsBox($config['rankings']),
            };
        });
    }

    /**
     * Ranking estilo "Box" (Top 1) usando Strategies
     *
     * @param array $rankings
     * @return array
     */
    private static function generateRankingsBox(array $rankings): array
    {
        $data = [];

        foreach ($rankings as $ranking) {
            $strategy = ranking_strategy_factory::make($ranking['table']);
            $result   = $strategy->fetch($ranking, 1);

            if (!empty($result)) {
                $data[] = $result[0];
            }
        }

        return ['rankings' => $data];
    }

    /**
     * Ranking estilo "Table" (Top X) usando Strategies
     *
     * @param array $rankings
     * @param int $limit
     * @return array
     */
    private static function generateRankingsTable(array $rankings, int $limit): array
    {
        $result = [];

        foreach ($rankings as $ranking) {
            $strategy = ranking_strategy_factory::make($ranking['table']);

            $result[] = [
                'title'    => $ranking['title'],
                'rankings' => $strategy->fetch($ranking, $limit),
            ];
        }

        return $result;
    }
}
