<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\date_time\time;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;

/**
 * Class AccountController
 *
 * Controlador responsável pela gestão de contas de usuários no painel de administração.
 *
 * @package App\admin
 */
class account_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Exibe a listagem de contas de usuários, permitindo a busca e paginação.
     *
     * @param request $req
     * @param responder $res
     * @return void
     */
    public function index(request $req, responder $res)
    {
        $accounts = user::query()->with(['memb_stat' => function ($query) {
            $query->select("IP as ip_address", "ServerName as server_name");
        }])->select("memb___id", "mail_addr", "bloc_code");

        if ($search = $req->search) {
            $accounts->where("memb___id", "like", "%{$search}%")
                ->or_where("mail_addr", "like", "%{$search}%");
        }

        $accounts = $accounts->paginate(12);

        $this->view("panels.admin.account.index", compact("accounts"))->title('Contas');
    }

    /**
     * Exibe a interface de edição para uma conta específica.
     *
     * @param request $req
     * @param responder $res
     * @param user $account
     * @return void
     */
    public function edit(request $req, responder $res, user $account)
    {
        $account->load('characters', 'cash_shop_data', 'pc_point_data');
        $vips = config('app.vip.types');
        $this->view("panels.admin.account.edit", compact("account", "vips"))->title('Gerenciar contas');
    }

    /**
     * Valida e atualiza os dados principais de uma conta (senha, e-mail e status de bloqueio).
     *
     * @param request $req
     * @param responder $res
     * @param user $account
     * @return mixed
     */
    public function update(request $req, responder $res, user $account)
    {
        $validate = $req->check([
            "memb__pwd" => "required",
            "mail_addr" => "required|email|unique:MEMB_INFO,mail_addr,{$account->memb___id},memb___id",
            "bloc_code" => "required|in:0,1",
        ], [
            "memb__pwd.required" => 'O campo senha é obrigatório',
            "mail_addr.required" => 'O campo email é obrigatório',
            "mail_addr.unique"   => 'Email já cadastrado',
            "mail_addr.email"    => 'Email inválido',
            "bloc_code.in"       => 'Código de bloqueio inválido.',
            "bloc_code.required" => 'O código de bloqueio é obrigatório.',
        ]);

        $account->memb__pwd = $validate['memb__pwd'];
        $account->mail_addr = $validate['mail_addr'];
        $account->bloc_code = $validate['bloc_code'];
        $account->save();

        return $res->success('Conta atualizada com sucesso!')->back();
    }

    /**
     * Atualiza o saldo de uma moeda (coin) específica para a conta selecionada.
     *
     * @param request $req
     * @param responder $res
     * @param user $account
     * @param string $coin
     * @return mixed
     */
    public function update_coin(request $req, responder $res, user $account, string $coin)
    {
        $validate = $req->check([
            "value" => "required|integer",
        ], [
            "value.required" => 'O valor é obrigatório.',
            "value.integer"  => 'O valor deve ser um número inteiro.',
        ]);

        $coinConfig = config("user.coins.{$coin}");
        $coinColumn = $coinConfig['column'];

        $account->load('cash_shop_data', 'pc_point_data');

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
            $account->{$coinColumn} = $validate['value'];
            $account->save();
        }

        return $res->success('Moedas da conta atualizadas com sucesso!')
            ->back();
    }

    public function update_vip(request $req, responder $res, user $account)
    {
        $validate = $req->check([
            "quantity" => "required|integer",
            "type_vip" => "required",
            "action"   => "required|in:add,remove",
        ], [
            "quantity.required" => 'A quantidade é obrigatória',
            "quantity.integer"  => 'A quantidade deve ser um número inteiro',
            "action.required"   => 'A ação é obrigatória',
            "action.in"         => 'Ação inválida',
        ]);

        $vip = config('app.vip');

        if (!in_array($validate['type_vip'], array_keys($vip['types']))) {
            return $res->success('Plano VIP não encontrado')->back();
        }

        if ($validate['action'] === 'add') {
            $accountExpireDate = $account->AccountExpireDate->is_future()
                ? time::parse($account->AccountExpireDate)->add_days($validate['quantity'])
                : time::now()->add_days($validate['quantity']);
        } else {
            $accountExpireDate = $account->AccountExpireDate->is_future()
                ? time::parse($account->AccountExpireDate)->sub_days($validate['quantity'])
                : time::now()->sub_days($validate['quantity']);

            if ($accountExpireDate->is_past()) {
                $validate['type_vip'] = 0;
            }
        }

        $account->AccountExpireDate = $accountExpireDate;
        $account->{$vip['column']}  = (int) $validate['type_vip'];
        $account->save();

        return $res->success('Plano VIP atualizado com sucesso!')->back();
    }

    /**
     * Alterna o status de bloqueio da conta (bloqueia se estiver ativa, ativa se estiver bloqueada).
     *
     * @param request $req
     * @param responder $res
     * @param user $account
     * @return mixed
     */
    public function toggle_block(request $req, responder $res, user $account)
    {
        $account->bloc_code = $account->bloc_code == 1 ? 0 : 1;
        $account->save();

        return $res->success($account->bloc_code == 1 ? 'Conta banida com sucesso!' : 'Conta desbanida com sucesso!')
            ->back();
    }
}
