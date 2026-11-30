<?php

namespace MUCRM\http\admin\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, guild, user};
use MUCRM\shared\services\platform_cache;

class dashboard_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke()
    {
        $stats = platform_cache::remember('admin_dashboard', 'wyd_counts', function () {
            return [
                'totalAccounts'   => user::query()->count(),
                'totalCharacters' => character::query()->count(),
                'playersOnline'   => user::query()->where('online', 1)->count(),
                'totalGuilds'     => guild::query()->count(),
                'totalAzul'       => character::query()->where('kingdom', 7)->count(),
                'totalVermelho'   => character::query()->where('kingdom', 8)->count(),
            ];
        });

        extract($stats);

        return $this->view('panels.admin.dashboard', compact(
            'totalAccounts',
            'totalCharacters',
            'playersOnline',
            'totalGuilds',
            'totalAzul',
            'totalVermelho'
        ))->title('Dashboard');
    }

    public function players_online()
    {
        $contas = user::query()->where('online', 1)->order_by('username')->limit(100)->get();

        return $this->view('panels.admin.players_online', compact('contas'))->title('Jogadores online');
    }
}
