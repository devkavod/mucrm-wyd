<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class plugin_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.plugin")->title('Configurações de Plugins');
    }

    public function update(request $req, responder $res)
    {
        $req->check([
            'top_class'                 => 'required',
            'shop_guardian'             => 'required',
            'shopping'                  => 'required',
            'shopping_combo'            => 'required',
            'market_character_active'   => 'required',
            'market_character_discount' => 'required|numeric',
            'market_character_coin'     => 'required|numeric',
        ]);

        config_write::set_many([
            'app.top_class.active'                             => ($req->input('top_class') === '1'),
            'app.plugins.shop_guardian'                        => ($req->input('shop_guardian') === '1'),
            'app.plugins.shopping'                             => ($req->input('shopping') === '1'),
            'app.plugins.shopping_combo'                       => ($req->input('shopping_combo') === '1'),
            'app.plugins.market_character.active'              => ($req->input('market_character_active') === '1'),
            'app.plugins.market_character.discount_percentage' => (int) $req->input('market_character_discount'),
            'app.plugins.market_character.coin'                => (int) $req->input('market_character_coin'),
        ]);

        return $res->success('Configurações de plugins atualizadas com sucesso!')->back('admin.config.plugin');
    }

    public function MarketItemUpdate(request $req, responder $res)
    {
        $rules = [
            'market_items_active'        => 'required',
            'market_items_discount'      => 'required|numeric',
            'market_items_price_min'     => 'required|numeric',
            'market_items_coin'          => 'required|numeric',
            'market_items_allow_normal'  => 'required|in:0,1',
            'market_items_allow_ancient' => 'required|in:0,1',
            'market_items_allow_harmony' => 'required|in:0,1',
            'market_items_allow_380'     => 'required|in:0,1',
        ];

        if ((bool) config('webshop.sockets_enabled', false)) {
            $rules['market_items_allow_socket'] = 'required|in:0,1';
        }

        $req->check($rules);

        $payload = [
            'app.plugins.market_items.active'              => ($req->input('market_items_active') === '1'),
            'app.plugins.market_items.discount_percentage' => (int) $req->input('market_items_discount'),
            'app.plugins.market_items.price_min'           => (int) $req->input('market_items_price_min'),
            'app.plugins.market_items.coin'                => (int) $req->input('market_items_coin'),
            'app.plugins.market_items.sell.allow_normal'   => ($req->input('market_items_allow_normal') === '1'),
            'app.plugins.market_items.sell.allow_ancient'  => ($req->input('market_items_allow_ancient') === '1'),
            'app.plugins.market_items.sell.allow_harmony'  => ($req->input('market_items_allow_harmony') === '1'),
            'app.plugins.market_items.sell.allow_380'      => ($req->input('market_items_allow_380') === '1'),
        ];

        if ((bool) config('webshop.sockets_enabled', false)) {
            $payload['app.plugins.market_items.sell.allow_socket'] = ($req->input('market_items_allow_socket') === '1');
        }

        config_write::set_many($payload);

        return $res->success('Configurações de plugins atualizadas com sucesso!')->back('admin.config.plugin');
    }
}
