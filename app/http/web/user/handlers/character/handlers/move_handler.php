<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{log, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\cash_shop_data;
use MUCRM\modules\account\models\character;
use MUCRM\modules\account\models\pc_point_data;
use MUCRM\modules\account\models\user;

class move_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe o formulário de teletransporte (mover) para o personagem.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        if (!config('user.character.previlegy.move.active')) {
            return $res->to("user.panel");
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("home");
        }

        return $this->view("user.character.move", compact('character'))->title('Mover Personagem');
    }

    /**
     * Valida e move o personagem para o mapa especificado.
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

        $config = config('user.character.previlegy.move');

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
            'move' => 'numeric',
        ], [
            'move.numeric' => 'Selecione um mapa válido',
        ]);

        $moves = array_filter(config('map'), fn($q) => $q['active'] === true);

        $moveSelected = $moves[$validate['move']] ?? null;

        if (!$moveSelected) {
            return $res->warning('Você selecionou um mapa inválido.')->back();
        }

        $collect = config('user.character.previlegy.move.collect');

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
        
        $born = explode("x", $moveSelected['born']);

        $character->MapPosX   = $born[0];
        $character->MapPosY   = $born[1];
        $character->MapNumber = $validate['move'];
        $character->save();

        return $res->success('Personagem movido para ' . $moveSelected['name'])->back();
    }
}
