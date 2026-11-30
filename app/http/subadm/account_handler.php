<?php

namespace MUCRM\http\subadm;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;

class account_handler extends handler
{

    protected string $layout = 'panels.subadm._layouts.app';
    public function __invoke()
    {
        $users = user::query()->where("is_subadmin", false)->get();
        return $this->view("panels.subadm.account.index", ['users' => $users]);
    }

    public function edit(responder $res, user $user)
    {
        $coins = config('user.coins');
        return $this->view("panels.subadm.account.edit", compact('user', 'coins'));
    }

    public function update(request $req, responder $res)
    {
        $validate = $req->check([
            'account' => 'required|string|min:1|alphanumeric|max:10',
            'value' => 'required|integer|min:1',
            'coin' => 'required|integer',
        ], [
            'account.required' => 'O campo de login é obrigatório',
            'account.min' => 'O campo de login está muito curto, precisa de 3 caracteres',
            'account.max' => 'O campo de login está muito grande, o máximo é de 10 caracteres',
        ]);

        $coinConfig = config("user.coins.{$validate['coin']}");
        $coinColumn = $coinConfig['column'];

        $account = user::query()->with('cash_shop_data', 'pc_point_data')->where("memb___id", $validate['account'])->first_or_fail();

        if ($coinConfig['table'] == 'CashShopData' && is_null($account->cash_shop_data)) {
            $account->cash_shop_data()->create([
                "AccountID" => $account->memb___id,
                $coinColumn => $validate['value'],
            ]);
        } else if ($coinConfig['table'] == 'CashShopData' && !is_null($account->cash_shop_data)) {
            $account->cash_shop_data->{$coinColumn} = $validate['value'];
            $account->cash_shop_data->save();
        } else if ($coinConfig['table'] == 'PcPointData' && is_null($account->pc_point_data)) {
            $account->pc_point_data()->create([
                "AccountID" => $account->memb___id,
                $coinColumn => $validate['value'],
            ]);
        } else if ($coinConfig['table'] == 'PcPointData' && !is_null($account->pc_point_data)) {
            $account->pc_point_data->{$coinColumn} = $validate['value'];
            $account->pc_point_data->save();
        } else {
            $account->{$coinColumn} += (int) $validate['value'];
            $account->save();
        }


        $res->success("Você adicinou {$validate['value']} {$coinConfig['name']} para o login {$validate['account']}")->back();
    }

    public function toggle_ban(responder $res, user $user){
        if($user->bloc_code) $user->bloc_code = 0;
        else $user->bloc_code = 1;
        
        $user->save();

        $res->success('Conta atualiza')->back();
    }
}