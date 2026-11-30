<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class user_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.user")->title('Configurações de Usuário');
    }

    public function update(request $req, responder $res)
    {
        $scope = $req->route('scope', 'coins');

        switch ($scope) {
            case 'coins':
                return $this->update_coins($req, $res);
            case 'privileges':
                return $this->updatePrivileges($req, $res);
            case 'exchange':
                return $this->updateExchange($req, $res);
            default:
                return $res->error('Escopo inválido')->back('admin.config.user');
        }
    }

    private function update_coins(request $req, responder $res)
    {
        $req->check([
            'coins' => 'required|array',
        ]);

        $coinsInput = $req->input('coins', []);
        $coins      = [];

        foreach ($coinsInput as $id => $data) {

            if (
                empty($data['name']) ||
                empty($data['table']) ||
                empty($data['column'])
            ) {
                continue;
            }

            $coins[$id] = [
                'name'   => trim($data['name']),
                'table'  => trim($data['table']),
                'column' => trim($data['column']),
            ];
        }

        config_write::set('user.coins', $coins);

        return $res
            ->success('Configurações de moedas salvas!')
            ->back('admin.config.user');
    }

    private function updatePrivileges(request $req, responder $res)
    {
        $validate = $req->check([
            'privileges'       => 'required|array',
            'columns'          => 'required|array',
            'alter_email'      => 'nullable|boolean',
            'alter_password'   => 'nullable|boolean',
            'alter_personalid' => 'nullable|boolean',
        ]);

        $privileges    = $req->input('privileges', []);
        $columns       = $req->input('columns', []);
        $updatePayload = [];

        foreach ($privileges as $key => $data) {
            $updatePayload["user.character.previlegy.{$key}.active"] = ($data['active'] === 'true');
            $updatePayload["user.character.previlegy.{$key}.vip"]    = (int) $data['vip'];

            if (isset($data['collect'])) {
                $updatePayload["user.character.previlegy.$key.collect.active"] = ($data['collect']['active'] === 'true');
                $updatePayload["user.character.previlegy.$key.collect.coin"]   = (int) $data['collect']['coin'];
                $updatePayload["user.character.previlegy.$key.collect.price"]  = (int) $data['collect']['price'];
            }
        }

        foreach ($columns as $key => $columnName) {
            $updatePayload["user.character.columns_profile.{$key}"] = trim($columnName);
        }

        $updatePayload["user.alter_email"]      = (bool) ($validate['alter_email'] ?? false);
        $updatePayload["user.alter_password"]   = (bool) ($validate['alter_password'] ?? false);
        $updatePayload["user.alter_personalid"] = (bool) ($validate['alter_personalid'] ?? false);

        config_write::set_many($updatePayload);

        return $res->success('Configurações de privilégios salvas!')->back('admin.config.user');
    }

    private function updateExchange(request $req, responder $res)
    {
        $req->check([
            'active'           => 'required',
            'coin_discount'    => 'required|numeric',
            'coin_receive'     => 'required|numeric',
            'quantity_remove'  => 'required|numeric',
            'quantity_receive' => 'required|numeric',
        ]);

        config_write::set_many([
            'user.exchange.active'           => ($req->input('active') === '1'),
            'user.exchange.coin_discount'    => (int) $req->input('coin_discount'),
            'user.exchange.coin_receive'     => (int) $req->input('coin_receive'),
            'user.exchange.quantity_remove'  => (int) $req->input('quantity_remove'),
            'user.exchange.quantity_receive' => (int) $req->input('quantity_receive'),
        ]);

        return $res->success('Configurações de troca salvas!')->back('admin.config.user');
    }
}
