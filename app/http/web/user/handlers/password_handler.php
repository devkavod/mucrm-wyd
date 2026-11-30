<?php

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;

class password_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index(responder $res)
    {
        $conta = $this->require_user($res);

        return $this->view('account.password', compact('conta'))->title('Segurança');
    }

    public function update(request $req, responder $res)
    {
        $conta = $this->require_user($res);
        $atual = (string) $req->input('atual');
        $nova = (string) $req->input('nova');

        if (!hash_equals((string) $conta->password, $atual)) {
            return $res->error('Senha atual inválida.')->back();
        }

        if (strlen($nova) < 4 || strlen($nova) > 12) {
            return $res->error('A nova senha precisa ter de 4 a 12 caracteres.')->back();
        }

        $conta->set_attribute('password', $nova);

        if (!$conta->save()) {
            return $res->error('Não foi possível salvar a senha.')->back();
        }

        return $res->success('Senha atualizada.')->to('user.password');
    }

    public function update_pin(request $req, responder $res)
    {
        $conta = $this->require_user($res);
        $pin = (string) $req->input('numerica');

        if (!ctype_digit($pin) || strlen($pin) !== 6) {
            return $res->error('A senha numérica precisa ter 6 números.')->back();
        }

        $conta->set_attribute('numerica', (int) $pin);

        if (!$conta->save()) {
            return $res->error('Não foi possível salvar a senha numérica.')->back();
        }

        return $res->success('Senha numérica atualizada.')->to('user.password');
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
