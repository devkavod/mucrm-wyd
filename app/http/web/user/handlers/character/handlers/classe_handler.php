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

class classe_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe o formulário de alteração de classe do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        if (!config('user.character.previlegy.classe.active')) {
            return $res->to("user.panel");
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("home");
        }

        return $this->view("user.character.classe", compact('character'))->title('Alterar Classe');
    }

    /**
     * Valida e atualiza a classe do personagem selecionado.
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

        $config = config('user.character.previlegy.classe');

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
            'classe' => 'numeric',
        ], [
            'classe.numeric' => 'Selecione uma classe válida',
        ]);

        $classes = array_filter(config('character.classes'), fn($q) => $q['active'] === true);

        $classSelected = $classes[$validate['classe']] ?? null;

        if (!$classSelected) {
            return $res->warning('Você selecionou uma classe inválida.')->back();
        }

        $collect = config('user.character.previlegy.classe.collect');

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

        $character->Class = $validate['classe'];
        $character->save();

        return $res->success('Classe alterada para ' . $classSelected['name'])->back();
    }
}
