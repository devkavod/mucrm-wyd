<?php

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\support\safe_query;
use MUCRM\shared\models\{balance, experience, server_config};

class info_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        $cfg = safe_query::one(fn () => server_config::query()->where('id', 1)->first());
        $exp = safe_query::rows(fn () => experience::query()->order_by('id')->get());
        $balance = safe_query::rows(fn () => balance::query()->order_by('index')->get());

        return $this->view('server', compact('cfg', 'exp', 'balance'))->title('Servidor');
    }
}
