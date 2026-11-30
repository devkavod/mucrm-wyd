<?php

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\support\safe_query;
use MUCRM\shared\models\{game_event, server_config};

class events_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        $cfg = safe_query::one(fn () => server_config::query()->where('id', 1)->first());
        $linhas = safe_query::rows(fn () => game_event::query()->order_by('id')->get());
        $grupos = [];

        foreach ($linhas as $linha) {
            if ((int) $linha->item_index === 0) {
                continue;
            }

            $grupos[$linha->npc][] = $linha;
        }

        return $this->view('events', compact('cfg', 'grupos'))->title('Eventos');
    }
}
