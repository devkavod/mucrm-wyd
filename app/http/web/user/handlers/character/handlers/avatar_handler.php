<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{log, request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\account\models\cash_shop_data;
use MUCRM\modules\account\models\character;
use MUCRM\modules\account\models\pc_point_data;
use MUCRM\modules\account\models\user;

class avatar_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe o formulário de alteração de avatar do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        if (!config('user.character.previlegy.avatar.active')) {
            return $res->to("user.panel");
        }

        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("user.panel");
        }

        return $this->view("user.character.avatar", compact('character'))->title('Atualizar Avatar');
    }

    /**
     * Valida e atualiza a imagem de avatar do personagem selecionado.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function update(request $req, responder $res)
    {
        $config = config('user.character.previlegy.avatar');

        if (!$config['active']) {
            return $res->warning('Funcionalidade desativada pelo administrador')->back();
        }

        $character = character::verify_and_get($req->name);

        if (!$character) {
            return $res->error('Personagem não encontrado')->back();
        }

        $vipTypes = config('app.vip.types');

        if ($config['vip'] > auth()->account_plan()) {
            return $res->warning('Disponível a partir do plano ' . $vipTypes[$config['vip']])->back();
        }

        if (uploaded_file::has("avatar_image")) {
            $file = uploaded_file::resolve("avatar_image");

            if (!$file->is_valid_mime(['image/gif', 'image/jpeg', 'image/png', 'image/webp'])) {
                return $res->error('Tipo de arquivo inválido.')->back();
            }

            if (!$file->is_valid_size(1)) {
                return $res->with_input('avatar_image', 'Tamanho do arquivo inválido, máximo de 1MB.')->back();
            }

            if ($character->Avatar && $character->Avatar !== 'default.png' && $character->Avatar !== 'no-avatar.png') {
                uploaded_file::delete("platform/avatar/{$character->Avatar}");
            }

            $extension = ($file->get_mime_type_original() === 'image/gif') ? 'gif' : 'webp';

            $fileName = md5($file->get_client_original_name() . time()) . '.' . $extension;

            ($file->get_mime_type_original() == 'image/gif')
                ? $file->store("platform/avatar", $fileName)
                : $file->store_as_webp("platform/avatar", $fileName, 300, 300, 80);

            $collect = config('user.character.previlegy.avatar.collect');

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

            $character->Avatar = $fileName;
            $character->save();

            return $res->success('Avatar atualizado')->back();
        }

        return $res->error('Você precisa selecionar uma imagem para o seu Avatar')->back();
    }
}
