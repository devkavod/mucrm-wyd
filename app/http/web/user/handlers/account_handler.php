<?php

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\responder;
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\account\support\safe_query;

class account_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index(responder $res)
    {
        $conta = $this->require_user($res);
        $personagens = safe_query::rows(function () use ($conta) {
            return $conta->characters()->order_by('slot')->get();
        });

        return $this->view('account.panel', compact('conta', 'personagens'))->title('Minha conta');
    }

    private function require_user(responder $res): user
    {
        $conta = auth::user();

        if (!$conta instanceof user) {
            $res->error('Entre na sua conta.')->to('login');
        }

        return $conta;
    }
}
