<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class pid_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('user.alter_personalid', true)) {
            res()->back();
        }
    }
    /**
     * Exibe o formulário de alteração do Personal ID.
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view("user.pid")->title('Trocar Personal ID');
    }

    /**
     * Valida e atualiza o Personal ID numérico da conta do usuário.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function update(request $req, responder $res)
    {
        $validate = $req->check([
            'pid' => 'required|min:7|numeric|max:7|string',
        ], [
            'pid.required' => 'O personal id é obrigatório.',
            'pid.min'      => 'O personal id deve ter exatamente 7 caracteres.',
            'pid.max'      => 'O personal id deve ter exatamente 7 caracteres.',
            'pid.numeric'  => 'O personal id deve ser numérica.',
            'pid.string'   => 'O personal id deve ser uma string.',
        ]);

        $user            = auth();
        $user->sno__numb = "111111{$validate['pid']}";
        $user->save();

        return $res->success('PersonalID atualizado')->back();
    }
}
