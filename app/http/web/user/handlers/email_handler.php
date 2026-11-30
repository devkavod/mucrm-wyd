<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class email_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('user.alter_email', true)) {
            res()->back();
        }
    }

    /**
     * Exibe o formulário de alteração de e-mail do usuário.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function index(request $req, responder $res)
    {
        return $this->view("user.email")->title('Trocar Email');
    }

    /**
     * Valida e atualiza o e-mail da conta do usuário.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function update(request $req, responder $res)
    {
        $validate = $req->check([
            'old_email' => 'required|email|min:4|max:200|string',
            'email'     => 'required|email|min:4|max:200|string|unique:MEMB_INFO,mail_addr,' . auth()->memb___id . ',memb___id',
        ], [
            'old_email.required' => 'O email antigo é obrigatório.',
            'old_email.email'    => 'O email antigo deve ser válido.',
            'old_email.min'      => 'O email antigo deve ter pelo menos 4 caracteres.',
            'old_email.max'      => 'O email antigo deve ter no máximo 200 caracteres.',
            'old_email.string'   => 'O email antigo deve ser uma string.',
            'email.required'     => 'O novo email é obrigatório.',
            'email.email'        => 'O novo email deve ser válido.',
            'email.min'          => 'O novo email deve ter pelo menos 4 caracteres.',
            'email.max'          => 'O novo email deve ter no máximo 200 caracteres.',
            'email.string'       => 'O novo email deve ser uma string.',
            'email.unique'       => 'O novo email já existe.',
        ]);

        $user = auth();

        if ($validate['old_email'] != $user->mail_addr) {
            return $res->error('Seu email antigo está errado.')->back();
        }

        if ($validate['old_email'] == $validate['email']) {
            return $res->warning('O novo email não pode ser igual o antigo.')->back();
        }

        $user->mail_addr = $validate["email"];
        $user->save();

        return $res->success('Email atualizado')->back();
    }
}
