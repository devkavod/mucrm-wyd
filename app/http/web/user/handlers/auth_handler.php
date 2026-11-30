<?php

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\account\support\safe_query;

class auth_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        if (auth::check()) {
            return res()->to('user.panel');
        }

        return $this->view('login')->title('Entrar');
    }

    public function login(request $req, responder $res)
    {
        $login = (string) $req->input('username');
        $senha = (string) $req->input('password');

        if ($login === '' || $senha === '') {
            return $res->error('Informe o usuário e a senha.')->back();
        }

        $conta = safe_query::one(fn () => user::query()->where('username', $login)->first());

        if (!$conta || !hash_equals((string) $conta->password, $senha)) {
            return $res->error('Usuário ou senha incorretos.')->back();
        }

        auth::login($conta);

        return $res->success('Login feito.')->to('user.panel');
    }

    public function logout(responder $res)
    {
        auth::logout();

        return $res->success('Você saiu.')->to('home');
    }
}
