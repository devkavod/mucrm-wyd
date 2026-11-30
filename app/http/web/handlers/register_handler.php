<?php

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\account\support\safe_query;
use MUCRM\engine\support\auth\auth;

class register_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        if (auth::check()) {
            return res()->to('user.panel');
        }

        return $this->view('register')->title('Criar Conta');
    }

    public function store(request $req, responder $res)
    {
        $login = (string) $req->input('username');
        $senha = (string) $req->input('password');
        $confirma = (string) $req->input('password_confirmation');

        if (!ctype_alnum($login) || strlen($login) < 4 || strlen($login) > 12) {
            return $res->error('O usuário precisa ter de 4 a 12 letras ou números.')->back();
        }

        if (strlen($senha) < 4 || strlen($senha) > 12) {
            return $res->error('A senha precisa ter de 4 a 12 caracteres.')->back();
        }

        if ($senha !== $confirma) {
            return $res->error('As senhas não conferem.')->back();
        }

        $existe = safe_query::one(fn () => user::query()->where('username', $login)->first());

        if ($existe) {
            return $res->error('Esse usuário já existe.')->back();
        }

        try {
            user::create([
                'user_id' => 1,
                'username' => $login,
                'password' => $senha,
                'created_at' => date('Y-m-d H:i:s'),
                'donate' => 0,
                'online' => 0,
                'numerica' => 0,
                'divina' => 0,
                'pix' => '0',
                'rubis' => 0,
            ]);
        } catch (\Throwable $e) {
            return $res->error('Não foi possível criar a conta.')->back();
        }

        $conta = safe_query::one(fn () => user::query()->where('username', $login)->first());

        if ($conta) {
            auth::login($conta);
        }

        return $res->success('Conta criada.')->to('user.panel');
    }
}
