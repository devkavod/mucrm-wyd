<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\shared\services\platform_cache;

class ranking_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.rankings")->title('Configurações de Ranking');
    }

    public function update(request $req, responder $res)
    {
        $scope = $req->route('scope', 'home');

        $req->check([
            'enable'   => 'required',
            'limit'    => 'required|numeric',
            'style'    => 'required|string',
            'rankings' => 'nullable|array',
        ]);

        $prefix = match($scope) {
            'home'        => 'rankings.home_stats',
            'home_events' => 'rankings.home_stats_events',
            default       => 'rankings.geral_stats'
        };

        $rankings = $req->input('rankings', []);

        $sanitizedRankings = [];

        foreach ($rankings as $rank) {
            if (empty($rank['title'])) {
                continue;
            }

            $item = [
                'title'  => trim($rank['title']),
                'table'  => trim($rank['table'] ?? 'Character'),
                'column' => trim($rank['column'] ?? 'Resets'),
                'tag'    => trim($rank['tag'] ?? 'RR'),
            ];

            // Inclui o slug apenas no escopo geral_stats se necessário
            if ($scope === 'geral') {
                $item['slug'] = str::slugfy($rank['title']);
            }

            $sanitizedRankings[] = $item;
        }

        config_write::set_many([
            "{$prefix}.enable"   => ($req->input('enable') === '1'),
            "{$prefix}.limit"    => (int) $req->input('limit'),
            "{$prefix}.style"    => $req->input('style'),
            "{$prefix}.rankings" => $sanitizedRankings,
        ]);

        platform_cache::flush_rankings();

        return $res->success('Configurações de ranking salvas!')->back('admin.config.ranking');
    }
}
