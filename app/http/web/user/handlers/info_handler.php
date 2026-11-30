<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\request;
use MUCRM\engine\support\responder;
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;
use MUCRM\shared\services\platform_cache;

class info_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe as informações gerais da conta do usuário.
     * Moedas ficam frescas (view chama get_coins). Lista de chars pode atrasar TTL.
     *
     * @return mixed
     */
    public function index()
    {
        $user = auth();

        if ($user) {
            $accountId = (string) $user->memb___id;

            $characters = platform_cache::remember('user_info', 'chars:' . mb_strtolower($accountId), function () use ($accountId) {
                $rows = [];

                foreach (
                    character::select('Name', 'Avatar', 'Class')
                        ->where('AccountID', $accountId)
                        ->get() as $row
                ) {
                    $rows[] = (object) [
                        'Name' => $row->Name,
                        'Avatar' => $row->Avatar,
                        'Class' => $row->Class,
                    ];
                }

                return $rows;
            });

            $user->set_relation('characters', collect($characters));
        }

        return $this->view("user.info")->title('Minhas Informações');
    }

    public function remove_vip(request $req, responder $res)
    {

        $req->check([
            'confirm_vip_remove' => 'required'
        ], [
            'confirm_vip_remove.required' => 'Você precisa concordar com os termos para continuar.'
        ]);

        $account = auth();
        $vip = config('app.vip');

        $account->AccountExpireDate = '1990-01-01 00:00:00';
        $account->{$vip['column']} = 0;
        $account->save();

        $res->success("Sua conta foi atualizada para o plano gratuito")->back('user.panel');
    }
}
