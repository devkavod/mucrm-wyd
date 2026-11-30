<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{log, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{Character, User, cash_shop_data, pc_point_data};

class nick_name_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe o formulário de alteração de apelido (nickname) do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        if (!config('user.character.previlegy.nickname.active')) {
            return $res->to("user.panel");
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("home");
        }

        return $this->view("user.character.nickname", compact('character'))->title('Alterar Nickname');
    }

    /**
     * Valida e atualiza o apelido do personagem, cobrando o valor se necessário.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function update(request $req, responder $res, string $name)
    {
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        auth()->load('account_character');

        $config = config('user.character.previlegy.nickname');

        if (!$config['active']) {
            return $res->warning('Funcionalidade desativada pelo administrador')->back();
        }

        $vipTypes = config('app.vip.types');

        if ($config['vip'] > auth()->account_plan()) {
            return $res->warning('Disponível a partir do plano ' . $vipTypes[$config['vip']])->back();
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        $validate = $req->check([
            'nickname' => 'required|min:4|alphanumeric|max:10|string|unique:Character,Name',
        ], [
            'nickname.required'     => 'O nickname do personagem é obrigatório.',
            'nickname.min'          => 'O nickname deve ter no mínimo 4 caracteres.',
            'nickname.max'          => 'O nickname deve ter no máximo 10 caracteres.',
            'nickname.string'       => 'O nickname deve conter apenas letras e números.',
            'nickname.unique'       => 'Este nickname já está em uso.',
            'nickname.alphanumeric' => 'O nickname só aceita letras e números',
        ]);

        if ($validate['nickname'] == $character->Name) {
            return $res->error('Você já está usando este nickname, informe um diferente')->back();
        }

        $collect = config('user.character.previlegy.nickname.collect');

        if ($collect['active']) {
            $price  = $collect['price'];
            $coin   = config('user.coins')[$collect['coin']];
            $column = $coin['column'];

            if (!$coin) {
                return $res->error('Moeda não encontrada, entre em contato com a administração')->back();
            }

            $coinDiscount = match ($coin['table']) {
                'CashShopData' => cash_shop_data::select("AccountID, {$column}")->where("AccountID", auth()->memb___id)->first(),
                'PcPointData' => pc_point_data::select("AccountID, {$column}")->where("AccountID", auth()->memb___id)->first(),
                default => user::select("memb___id, {$column}")->where("memb___id", auth()->memb___id)->first(),
            };

            if (!$coinDiscount) {
                return $res->error('Moeda não encontrada, entre em contato com a administração')->back();
            }

            if ($coinDiscount->$column < $price) {
                return $res->warning('Você não possuí o valor de ' . $price . ' ' . $coin['name'])->back();
            }

            $response = \DB::transaction(function () use ($coinDiscount, $column, $price) {
                try {
                    $coinDiscount->{$column} = (int) $coinDiscount->{$column} - (int) $price;
                    $coinDiscount->save();
                    return true;
                } catch (\Exception $e) {
                    log::error('Erro ao atualizar a moeda do usuário: ' . $e->getMessage());
                    return false;
                }
            });

            if (!$response) {
                return $res->error('Ocorreu um erro ao atualizar a moeda do usuário, entre em contato com a administração')->back();
            }
        }

        $accountCharacter = auth()->account_character;

        $gameIDC = array_search($character->Name, $accountCharacter->to_array()) ?: '';

        if ($gameIDC) {
            $accountCharacter->$gameIDC = $validate['nickname'];
            $accountCharacter->save();
        }

        $character->set_attribute('Name', $validate['nickname']);
        $character->save();

        return $res->success('Nickname updated')->back("user.character.profile", ['name' => $character->Name]);
    }
}
