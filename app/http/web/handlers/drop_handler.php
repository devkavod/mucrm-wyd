<?php

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\request;
use MUCRM\http\handler;
use MUCRM\modules\account\support\safe_query;
use MUCRM\shared\models\drop_list;

class drop_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index(request $req)
    {
        $busca = (string) $req->input('q', '');

        $linhas = safe_query::rows(function () use ($busca) {
            $query = drop_list::query()->order_by('nome')->limit(60);

            if ($busca !== '') {
                $query->where('nome', 'like', '%' . $busca . '%');
            }

            return $query->get();
        });

        return $this->view('drop', compact('busca', 'linhas'))->title('Drop');
    }
}
