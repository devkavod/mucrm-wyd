<?php

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, user};
use MUCRM\modules\account\support\safe_query;
use MUCRM\modules\hall_fame\support\ranking_catalog;
use MUCRM\modules\post\models\post;
use MUCRM\shared\models\server_config;

class home_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        $online = safe_query::number(fn () => user::query()->where('online', 1)->count());
        $contas = safe_query::number(fn () => user::query()->count());
        $azuis = safe_query::number(fn () => character::query()->where('kingdom', 7)->count());
        $vermelhos = safe_query::number(fn () => character::query()->where('kingdom', 8)->count());
        $cfg = safe_query::one(fn () => server_config::query()->where('id', 1)->first());

        $noticias = safe_query::rows(function () {
            return post::query()->with('category')->where('active', 1)->order_by('created_at', 'DESC')->limit(5)->get();
        });

        $rankings = ranking_catalog::panels('home_stats');
        $rankingsEvento = ranking_catalog::panels('home_stats_events');
        $nome = (string) config('app.server.name', 'WYD');

        return $this->view('home', compact(
            'online',
            'contas',
            'azuis',
            'vermelhos',
            'cfg',
            'noticias',
            'rankings',
            'rankingsEvento'
        ))->title('Início', $nome . ' — a lenda continua.');
    }

    public function online()
    {
        $contas = safe_query::rows(function () {
            return user::query()->where('online', 1)->order_by('username')->limit(100)->get();
        });

        return $this->view('online', compact('contas'))->title('Jogadores no ar');
    }
}
